from flask import Flask, request, jsonify
from flask_cors import CORS
import phonenumbers
from phonenumbers import geocoder, carrier, timezone

app = Flask(__name__)
CORS(app)

@app.route("/")
def home():
    return jsonify({
        "message": "Phone Detector API is running"
    })

@app.route("/health")
def health():
    return jsonify({
        "status": "ok"
    })

@app.route("/api/detect", methods=["POST"])
def detect_phone():
    data = request.get_json()

    phone = data.get("phone", "")
    region = data.get("region", "NG")

    if not phone:
        return jsonify({
            "success": False,
            "message": "Phone number is required"
        }), 400

    try:
        parsed = phonenumbers.parse(phone, region)

        result = {
            "input": phone,
            "valid": phonenumbers.is_valid_number(parsed),
            "possible": phonenumbers.is_possible_number(parsed),
            "international": phonenumbers.format_number(
                parsed,
                phonenumbers.PhoneNumberFormat.INTERNATIONAL
            ),
            "national": phonenumbers.format_number(
                parsed,
                phonenumbers.PhoneNumberFormat.NATIONAL
            ),
            "e164": phonenumbers.format_number(
                parsed,
                phonenumbers.PhoneNumberFormat.E164
            ),
            "country": geocoder.description_for_number(parsed, "en"),
            "carrier": carrier.name_for_number(parsed, "en") or "Unknown",
            "timezone": list(timezone.time_zones_for_number(parsed))
        }

        return jsonify({
            "success": True,
            "data": result
        })

    except Exception as e:
        return jsonify({
            "success": False,
            "message": str(e)
        }), 400

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000, debug=True)