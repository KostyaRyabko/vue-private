import { Loader } from '@googlemaps/js-api-loader';

let map;
const mapElem = document.getElementById('map');

// env should be used
const loader = new Loader({
  apiKey: 'AIzaSyArdF_KaXeCLyFk6bv56hpL6OBz7X6qgqc',
  language: $('html').attr('lang'),
  libraries: ["places"] // for address input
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

  initGoogleAddress();
});

/**
 *
 * @param googleAddressBlock - is a parent block with class .google-address-block
 *
 * Address autocomplete input - .google-address-input
 * City input - .google-city-input
 * Postcode input - .google-postcode-input
 */
function googleAddressAutocomplete(googleAddressBlock) {
  const googleAddressInput = googleAddressBlock.querySelector('.google-address-input'),
      googleCityInput = googleAddressBlock.querySelector('.google-city-input'),
      googlePostcodeInput = googleAddressBlock.querySelector('.google-postcode-input');
  const autocomplete = new google.maps.places.Autocomplete(googleAddressInput, {
    fields: ["address_components", "geometry", "name"],
    types: ["address"],
  });

  autocomplete.addListener('place_changed', function () {
    const place = autocomplete.getPlace();
    if (!place.geometry) {
      return;
    }
    fillInAddress(place);
  });

  function fillInAddress(place) {
    const addressNameFormat = {
      'locality': 'long_name',
      'postal_town': 'long_name',
      'postal_code': 'short_name',
      'administrative_area_level_1': 'short_name',
    };
    const getAddressComp = function (type) {
      for (const component of place.address_components) {
        if (component.types[0] === type) {
          return component[addressNameFormat[type]];
        }
      }
      return '';
    };

    googleAddressInput.value = place.name;
    googleCityInput.value = getAddressComp('locality')
      || getAddressComp('postal_town')
      || getAddressComp('administrative_area_level_1');
    googlePostcodeInput.value = getAddressComp('postal_code');

    // update localStorage for checkout page
    if (typeof fillAddressAutocompleteStorage === 'function') {
      fillAddressAutocompleteStorage();
    }
  }
}

function initGoogleAddress() {
  Array.prototype.forEach.call(
      document.getElementsByClassName("google-address-block"),
      function (googleAddressBlock) {
        googleAddressAutocomplete(googleAddressBlock);
      }
  );
}
