class Cookie {
  static set(nom, valor, dies = 30) {
    const data = new Date();
    data.setTime(data.getTime() + dies * 24 * 60 * 60 * 1000);
    document.cookie = `${nom}=${valor}; expires=${data.toUTCString()}; path=/`;
  }

  static get(nom) {
    const cookies = document.cookie.split('; ');
    for (const cookie of cookies) {
      const [clau, valor] = cookie.split('=');
      if (clau === nom) return valor;
    }
    return null;
  }

  static delete(nom) {
    document.cookie = `${nom}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/`;
  }

  static deleteAll() {
    const cookies = document.cookie.split('; ');
    for (const cookie of cookies) {
      Cookie.delete(cookie.split('=')[0]);
    }
  }
}

const contingut = document.getElementById('contingut');
const modal = document.getElementById('modal');
const missatge = document.getElementById('missatge');

function mostrarRebuig() {
  modal.style.display = 'none';
  contingut.classList.remove('borros');
  contingut.innerHTML = `
    <h1>Ho sentim, només si ets adult pots veure aquesta pàgina</h1>
    <p>Prova a recarregar la web</p>
    <button id="tornar">Quina badada, vull tornar a respondre</button>`;

  document.getElementById('tornar').addEventListener('click', () => {
    Cookie.delete('edat');
    location.reload();
  });
}

document.getElementById('si').addEventListener('click', () => {
  modal.style.display = 'none';
  contingut.classList.remove('borros');
});

document.getElementById('no').addEventListener('click', () => {
  Cookie.set('edat', 'no');
  mostrarRebuig();
});

document.getElementById('esborrar').addEventListener('click', () => {
  Cookie.deleteAll();
  location.reload();
});

if (Cookie.get('edat') === 'no') {
  mostrarRebuig();
} else {
  if (Cookie.get('visitat')) {
    missatge.textContent = "Disculpa les molèsties, ens hem d'assegurar que ets major d'edat. T'importa tornar a respondre?";
  } else {
    missatge.textContent = 'És la primera vegada que ens visites?';
  }
  Cookie.set('visitat', 'si');
  modal.style.display = 'block';
}
