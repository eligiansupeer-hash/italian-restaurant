const menu = [
  { name: 'Pasta', price: 10 },
  { name: 'Pizza', price: 15 },
  { name: 'Risotto', price: 20 }
];

const contacto = {
  nombre: '',
  email: '',
  mensaje: ''
};

document.addEventListener('DOMContentLoaded', function() {
  const menuList = document.getElementById('menu');
  const contactoForm = document.getElementById('contacto');

  menu.forEach(item => {
    const menuItem = document.createElement('li');
    menuItem.textContent = `${item.name} - $${item.price}`;
    menuList.appendChild(menuItem);
  });

  contactoForm.addEventListener('submit', function(event) {
    event.preventDefault();
    const nombre = document.getElementById('nombre').value;
    const email = document.getElementById('email').value;
    const mensaje = document.getElementById('mensaje').value;
    console.log(nombre, email, mensaje);
  });
});