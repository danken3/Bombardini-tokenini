import { Controller } from '@hotwired/stimulus';
import * as L from 'leaflet';
import 'leaflet/dist/leaflet.min.css';

export default class extends Controller {
    static values = { cities: Array };
    static targets = ['map', 'search', 'info'];

    connect() {
        this.map = L.map(this.mapTarget).setView([52.0, 19.0], 6);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap',
        }).addTo(this.map);

        this.markers = {};

        for (const city of this.citiesValue) {
            this.markers[city.id] = L.circleMarker([city.lat, city.lng], { radius: 8 })
                .bindTooltip(city.name)
                .on('click', () => this.showCity(city))
                .addTo(this.map);
        }
    }
    search() {
        const text = this.searchTarget.value.trim().toLowerCase();

        if (text === '') {
            return;
        }

        const city = this.citiesValue.find(c => c.name.toLowerCase().startsWith(text));

        if (!city) {
            alert('Nie znaleziono miasta');
            return;
        }

        this.map.setView([city.lat, city.lng], 10);
        this.markers[city.id].openTooltip();

        this.showCity(city);
    }

    showCity(city) {
        // czyścimy panel
        this.infoTarget.innerHTML = '';

        const title = document.createElement('h2');
        title.textContent = city.name;

        const coords = document.createElement('p');
        coords.textContent = 'Współrzędne: ' + city.lat + ', ' + city.lng;

        this.infoTarget.append(title, coords);

        if (city.forecast) {
            const forecast = document.createElement('div');
            forecast.innerHTML = `
                <h3>Prognoza</h3>
                <p>Data: ${city.forecast.date}</p>
                <p>Temperatura: ${city.forecast.temperature}°C</p>
                <p>Prędkość wiatru: ${city.forecast.windSpeed} km/h</p>
                <p>Opady: ${city.forecast.precipitation} mm</p>
                <p>Pylenie: ${city.forecast.pollenLevel}</p>
            `;
            this.infoTarget.append(forecast);
        }
    }

    disconnect() {
        this.map.remove();
    }
}
