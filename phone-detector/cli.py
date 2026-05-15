import argparse
from detector import get_carrier

if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Enterprise Phone Carrier Detector")
    parser.add_argument("--phone", required=True, help="Phone number (e.g. +2348031234567)")
    args = parser.parse_args()

    result = get_carrier(args.phone)
    print(result)