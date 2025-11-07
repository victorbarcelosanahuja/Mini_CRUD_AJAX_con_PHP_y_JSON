console.log('main.js cargado correctamente: listo para implementar fetch().');

// Constantes DOM
const URL_API_SERVIDOR = '/api.php';
const tbody = document.getElementById('tbody');
const form = document.getElementById('formCreate');
const msg = document.getElementById('msg');

// Variables de estado
let modoEdicion = false;
let indiceEdicion = null;

// Mostrar mensaje temporal
function mostrarMsg(tipo, texto) {
  msg.className = tipo;
  msg.textContent = texto;
  if (tipo) setTimeout(() => { msg.textContent = ''; msg.className = ''; }, 2000);
}

// Renderizar tabla
function renderTabla(usuarios) {
  tbody.innerHTML = '';
  usuarios.forEach((u, i) => {
    tbody.innerHTML += `
      <tr>
        <td>${i + 1}</td>
        <td>${u.nombre}</td>
        <td>${u.email}</td>
        <td>
          <button data-pos="${i}" class="editar">Editar</button>
          <button data-pos="${i}" class="eliminar">Eliminar</button>
        </td>
      </tr>`;
  });
}

// Obtener lista
async function listar() {
  const res = await fetch(`${URL_API_SERVIDOR}?action=list`);
  const data = await res.json();
  if (data.ok) renderTabla(data.data);
}

// Crear o actualizar usuario
form.addEventListener('submit', async e => {
  e.preventDefault();
  const nombre = form.nombre.value.trim();
  const email = form.email.value.trim();
  if (!nombre || !email) return mostrarMsg('error', 'Faltan campos.');

  const action = modoEdicion ? 'update' : 'create';
  const body = modoEdicion ? { index: indiceEdicion, nombre, email } : { nombre, email };

  const res = await fetch(`${URL_API_SERVIDOR}?action=${action}`, {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(body)
  });
  const data = await res.json();

  if (data.ok) {
    renderTabla(data.data);
    form.reset();
    mostrarMsg('ok', modoEdicion ? 'Usuario actualizado.' : 'Usuario creado.');
    modoEdicion = false;
    indiceEdicion = null;
    form.querySelector('button[type="submit"]').textContent = 'Guardar';
  } else mostrarMsg('error', data.error);
});

// Eliminar o editar usuario
tbody.addEventListener('click', async e => {
  const btn = e.target;
  if (btn.matches('button.eliminar')) {
    const index = btn.dataset.pos;
    if (!confirm('¿Eliminar usuario?')) return;
    const res = await fetch(`${URL_API_SERVIDOR}?action=delete`, {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ index })
    });
    const data = await res.json();
    if (data.ok) {
      renderTabla(data.data);
      mostrarMsg('ok', 'Usuario eliminado.');
    } else mostrarMsg('error', data.error);
  }

  if (btn.matches('button.editar')) {
    const index = btn.dataset.pos;
    const fila = btn.closest('tr');
    const nombre = fila.children[1].textContent;
    const email = fila.children[2].textContent;

    form.nombre.value = nombre;
    form.email.value = email;
    modoEdicion = true;
    indiceEdicion = index;
    form.querySelector('button[type="submit"]').textContent = 'Actualizar';
    mostrarMsg('ok', 'Editando usuario...');
  }
});

// Cargar lista inicial
listar();
