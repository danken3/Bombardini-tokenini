import { Controller } from '@hotwired/stimulus';
import * as L from 'leaflet';
import 'leaflet/dist/leaflet.min.css';

export default class extends Controller {
    static values = {
        cities: Array,
        locale: String,
        translations: Object
    };

    static targets = [
        'map',
        'search',
        'info',
        'suggestions',
        'searchWrapper'
    ];

    connect() {
        this.map = L.map(this.mapTarget)
            .setView([52.0, 19.0], 6);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap',
        }).addTo(this.map);

        this.markers = {};

        for (const city of this.citiesValue) {
            this.markers[city.id] = L.circleMarker(
                [city.lat, city.lng],
                { radius: 8 }
            )
                .bindTooltip(city.name)
                .on('click', () => this.showCity(city))
                .addTo(this.map);
        }
    }

    // Generowanie podpowiedzi wyszukiwania
    suggest() {
        const text = this.searchTarget.value
            .trim()
            .toLowerCase();

        this.suggestionsTarget.innerHTML = '';

        if (text === '') {
            this.hideSuggestions();
            return;
        }

        const matchingCities = this.citiesValue.filter(
            city => city.name.toLowerCase().startsWith(text)
        );

        if (matchingCities.length === 0) {
            this.hideSuggestions();
            return;
        }

        for (const city of matchingCities) {
            const suggestion = document.createElement('button');

            suggestion.type = 'button';
            suggestion.className = 'search-suggestion';

            // Pasujący fragment nazwy miasta
            const underline = document.createElement('span');

            underline.className = 'search-highlight';
            underline.textContent = city.name.substring(
                0,
                text.length
            );

            // Pozostała część nazwy miasta
            const remainingText = document.createTextNode(
                city.name.substring(text.length)
            );

            suggestion.append(underline, remainingText);

            // Wybranie miasta po kliknięciu podpowiedzi
            suggestion.addEventListener('click', () => {
                this.selectCity(city);
            });

            this.suggestionsTarget.appendChild(suggestion);
        }

        this.suggestionsTarget.hidden = false;
    }

    // Ukrywanie podpowiedzi
    hideSuggestions() {
        this.suggestionsTarget.hidden = true;
        this.suggestionsTarget.innerHTML = '';
    }

    // Ukrywanie podpowiedzi po kliknięciu poza wyszukiwarką
    closeOutside(event) {
        if (!this.searchWrapperTarget.contains(event.target)) {
            this.hideSuggestions();
        }
    }

    // Wybranie miasta
    selectCity(city) {
        this.searchTarget.value = city.name;

        this.hideSuggestions();

        this.map.setView([city.lat, city.lng], 10);
        this.markers[city.id].openTooltip();

        this.showCity(city);
    }

    // Wyszukiwanie przyciskiem lub Enterem
    search() {
        const text = this.searchTarget.value
            .trim()
            .toLowerCase();

        if (text === '') {
            return;
        }

        // Najpierw szukamy dokładnej nazwy
        const city = this.citiesValue.find(
            c => c.name.toLowerCase() === text
        ) || this.citiesValue.find(
            c => c.name.toLowerCase().startsWith(text)
        );

        if (!city) {
            this.hideSuggestions();
            alert(this.translationsValue.notFound);
            return;
        }

        this.selectCity(city);
    }


    showCity(city) {
        this.infoTarget.innerHTML = '';

        const t = this.translationsValue;

        const locale = this.localeValue === 'en'
            ? 'en-GB'
            : 'pl-PL';

        const title = document.createElement('h2');
        title.textContent = city.name + ' ';

        const country = document.createElement('span');
        country.className = 'country-badge';
        country.textContent = city.country;

        title.append(country);

        const coords = document.createElement('p');

        coords.textContent =
            t.coordinates + ': ' + city.lat + ', ' + city.lng;

        this.infoTarget.append(title, coords);

        const time = document.createElement('p');

        time.textContent = t.time + ': ' +
            new Date().toLocaleString(locale, {
                timeZone: city.timezone,
                dateStyle: 'full',
                timeStyle: 'medium'
            });

        const offset = new Intl.DateTimeFormat(locale, {
            timeZone: city.timezone,
            timeZoneName: 'shortOffset'
        }).formatToParts(new Date())
            .find(part => part.type === 'timeZoneName')
            .value;

        time.textContent += ' (' + city.timezone + ', ' + offset + ')';

        this.infoTarget.append(time);

        if (!city.forecast) {
            const message = document.createElement('p');
            message.textContent = t.noForecast;

            this.infoTarget.append(message);
            return;
        }

        const forecast = document.createElement('div');

        const heading = document.createElement('h3');
        heading.textContent = t.forecast;

        const icon = document.createElement('div');
        icon.className = 'weather-icon';

        icon.textContent = this.getWeatherIcon(
            city.forecast.temperature,
            city.forecast.precipitation
        );

        const temperature = document.createElement('div');
        temperature.className = 'weather-temperature';

        const formatNumber = new Intl.NumberFormat(locale, {
            maximumFractionDigits: 2
        });

        temperature.textContent =
            formatNumber.format(city.forecast.temperature) + '°C';

        const pollenLevels = {
            'Niski': t.low,
            'Średni': t.medium,
            'Wysoki': t.high
        };

        const pollen = pollenLevels[city.forecast.pollenLevel]
            ?? city.forecast.pollenLevel;

        forecast.append(heading, icon, temperature);

        const details = [
            ['📅 ' + t.date, city.forecast.date],

            ['💨 ' + t.wind,
                formatNumber.format(city.forecast.windSpeed) + ' km/h'],

            ['💧 ' + t.precipitation,
                formatNumber.format(city.forecast.precipitation) + ' mm'],

            ['🌿 ' + t.pollen, pollen]
        ];

        for (const [label, value] of details) {
            const paragraph = document.createElement('p');

            paragraph.textContent = label + ': ' + value;

            forecast.append(paragraph);
        }

        this.infoTarget.append(forecast);
    }


    getWeatherIcon(temperature, precipitation) {
        if (temperature <= 0 && precipitation > 0) {
            return '🌨️';
        }

        if (precipitation >= 7) {
            return '☔';
        }

        if (precipitation > 0) {
            return '🌧️';
        }

        if (temperature <= 0) {
            return '❄️';
        }

        if (temperature > 20) {
            return '☀️';
        }

        return '⛅';
    }

    disconnect() {
        this.map.remove();
    }
}
