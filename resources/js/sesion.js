import { reactive } from 'vue';

// Datos de la sesión compartidos por toda la aplicación
export const sesion = reactive({
    token: localStorage.getItem('token'),
    usuario: JSON.parse(localStorage.getItem('usuario') || 'null'),
});

export function iniciarSesion(token, usuario) {
    localStorage.setItem('token', token);
    localStorage.setItem('usuario', JSON.stringify(usuario));
    sesion.token = token;
    sesion.usuario = usuario;
}

export function cerrarSesion() {
    localStorage.removeItem('token');
    localStorage.removeItem('usuario');
    sesion.token = null;
    sesion.usuario = null;
}