import phonenumbers
from phonenumbers import carrier

def get_carrier(phone_number: str) -> dict:
    """
    Detects the network service provider (carrier) from a phone number.
    Returns carrier name and country.
    """
    try:
        parsed = phonenumbers.parse(phone_number, None)
        
        if not phonenumbers.is_valid_number(parsed):
            return {"success": False, "message": "Invalid phone number"}
        
        carrier_name = carrier.name_for_number(parsed, "en")
        country = phonenumbers.region_code_for_number(parsed)
        
        return {
            "success": True,
            "phone": phone_number,
            "carrier": carrier_name or "Unknown Carrier",
            "country": country,
            "valid": True
        }
    except Exception as e:
        return {"success": False, "message": str(e)}