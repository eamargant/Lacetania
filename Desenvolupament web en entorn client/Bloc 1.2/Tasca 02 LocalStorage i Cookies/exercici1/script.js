const formulari = document.getElementById('formulari');
const input = document.getElementById('titol');
const llista = document.getElementById('llista');

function mostrarLlista() {
  llista.innerHTML = '';
  for (let i = 0; i < localStorage.length; i++) {
    const li = document.createElement('li');
    li.textContent = localStorage.getItem(localStorage.key(i));
    llista.appendChild(li);
  }
}

if (typeof Storage === 'undefined') {
  alert('El teu navegador no permet utilitzar localStorage');
} else {
  formulari.addEventListener('submit', (e) => {
    e.preventDefault();
    const titol = input.value.trim();
    if (titol === '') return;

    localStorage.setItem(titol, titol);
    input.value = '';
    mostrarLlista();
  });

  mostrarLlista();
}
