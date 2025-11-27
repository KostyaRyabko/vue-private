import { Loader } from '@googlemaps/js-api-loader';

let map;
const mapElem = document.getElementById('map');

// env should be used
const loader = new Loader({
  apiKey: 'AIzaSyB_aT_ISe1S1XIqgVN1XIFmbkIqtWtgFZg',
  language: $('html').attr('lang')
});

const config = {
  coords: {
    lat: 59.543566,
    lng: 18.047891,
  },
  zoom: 17,
};

loader.load().then(() => {
  if (mapElem !== null) {
    map = new google.maps.Map(mapElem, {
      center: config.coords,
      zoom: config.zoom,
    });

    new google.maps.Marker({
      position: config.coords,
      map,
    });
  }
});
