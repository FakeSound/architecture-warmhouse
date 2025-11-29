from flask import Flask, request, jsonify
import random
from datetime import datetime

app = Flask(__name__)

# Маппинг sensor_id -> location
SENSOR_LOCATION_MAP = {
    "1": "Living Room",
    "2": "Bedroom",
    "3": "Kitchen"
}

# Обратный маппинг location -> sensor_id
LOCATION_SENSOR_MAP = {
    "Living Room": "1",
    "Bedroom": "2",
    "Kitchen": "3"
}

def get_location_by_sensor(sensor_id):
    """Получить location по sensor_id"""
    return SENSOR_LOCATION_MAP.get(sensor_id, "Unknown")

def get_sensor_by_location(location):
    """Получить sensor_id по location"""
    return LOCATION_SENSOR_MAP.get(location, "0")

@app.route('/temperature', methods=['GET'])
def get_temperature():
    location = request.args.get('location', '')
    sensor_id = request.args.get('sensor_id', '')

    # If no location is provided, use a default based on sensor ID
    if not location and sensor_id:
        location = get_location_by_sensor(sensor_id)

    # If no sensor ID is provided, generate one based on location
    if not sensor_id and location:
        sensor_id = get_sensor_by_location(location)

    # If both are empty, use defaults
    if not location:
        location = "Unknown"
    if not sensor_id:
        sensor_id = "0"

    temperature = round(random.uniform(-10.0, 35.0), 1)

    return jsonify({
        'value': temperature,
        'unit': 'celsius',
        'timestamp': datetime.now().strftime('%Y-%m-%dT%H:%M:%SZ'),
        'location': location,
        'status': 'active',
        'sensor_id': sensor_id,
        'sensor_type': 'temperature',
        'description': f'Temperature reading from {location}'
    })

@app.route('/temperature/<sensor_id>', methods=['GET'])
def get_temperature_by_sensor(sensor_id):
    # Определяем location на основе sensor_id
    location = get_location_by_sensor(sensor_id)

    temperature = round(random.uniform(-10.0, 35.0), 1)

    return jsonify({
        'value': temperature,
        'unit': 'celsius',
        'timestamp': datetime.now().strftime('%Y-%m-%dT%H:%M:%SZ'),
        'location': location,
        'status': 'active',
        'sensor_id': sensor_id,
        'sensor_type': 'temperature',
        'description': f'Temperature reading from sensor {sensor_id} in {location}'
    })

@app.route('/health', methods=['GET'])
def health_check():
    return jsonify({'status': 'ok'})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=8081, debug=True)