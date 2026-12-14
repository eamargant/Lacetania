const API_KEY = 'bb9565a13194d2cf79deb53dd3ea9648';
const RC_API_KEY = 'rc_live_6054a69bec8f4a8da71269562fc10798';

const cosTaula = document.querySelector('#taula tbody');

function mostrarPais(pais) {
  const nomOficial = pais.names.translations?.spa?.official ?? pais.names.official;
  const monedes = (pais.currencies ?? []).map((m) => m.name).join(', ') || 'No definides';
  const idiomes = (pais.languages ?? []).map((i) => i.name).join(', ') || 'No definits';
  const capital = (pais.capitals ?? []).map((c) => c.name).join(', ') || 'No definida';
  const fronteres = pais.borders?.length ? pais.borders.join(', ') : 'No definides';
  const zones = pais.timezones?.length ? pais.timezones.join(', ') : 'No definides';

  const fila = document.createElement('tr');
  fila.innerHTML = `
    <td><img src="${pais.flag.url_png}" alt="Bandera de ${pais.names.common}"></td>
    <td>
      <ul>
        <li>Nom oficial: ${nomOficial}</li>
        <li>Monedes: ${monedes}</li>
        <li>Idiomes: ${idiomes}</li>
        <li>Codi del país: ${pais.flag.emoji ?? ''} ${pais.codes.alpha_3}</li>
        <li>Capital: ${capital}</li>
        <li>Habitants: ${pais.population}</li>
        <li>Fronteres: ${fronteres}</li>
        <li>Zones horàries: ${zones}</li>
      </ul>
    </td>`;
  cosTaula.appendChild(fila);
}

function whereAmI(lat, lng) {
  fetch(`https://api.apilayer.net/positionstack/v1/reverse?access_key=${API_KEY}&query=${lat},${lng}`)
    .then((resposta) => {
      if (!resposta.ok) {
        throw new Error(`Problema amb la geocodificació (codi ${resposta.status}). Massa peticions o clau incorrecta?`);
      }
      return resposta.json();
    })
    .then((dades) => {
      console.log(dades);
      if (dades.error) throw new Error(`API positionstack: ${dades.error.message}`);

      const ubicacio = dades.data?.[0];
      if (!ubicacio) throw new Error(`No s'ha trobat cap ubicació per a ${lat}, ${lng}`);

      const ciutat = ubicacio.locality ?? ubicacio.administrative_area ?? ubicacio.region;
      console.log(`Esteu a ${ciutat}, ${ubicacio.country}`);

      return fetch(`https://api.restcountries.com/countries/v5/codes.alpha_3/${ubicacio.country_code}`, {
        headers: { Authorization: `Bearer ${RC_API_KEY}` },
      });
    })
    .then((resposta) => {
      if (!resposta.ok) throw new Error(`País no trobat (codi ${resposta.status})`);
      return resposta.json();
    })
    .then((dades) => {
      const pais = dades.data?.objects?.[0];
      if (!pais) throw new Error('restcountries no ha retornat cap país');
      mostrarPais(pais);
    })
    .catch((error) => console.error(`Error: ${error.message}`));
}

whereAmI(52.508, 13.381);
whereAmI(19.037, 72.873);
whereAmI(-33.933, 18.474);

/*
 * 7. Pregunta teòrica: Si recàrregues la pàgina, apareixen els resultats en el mateix ordre?
 *
 * Les tres crides a whereAmI() es fan una darrere l'altra, però fetch()
 * és asíncron: no espera la resposta, sinó que retorna una promesa i el codi continua.
 * Per això l'ordre de les files (i dels missatges
 * de la consola) pot canviar en recarregar la pàgina.
 */
