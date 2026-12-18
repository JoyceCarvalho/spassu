import './stimulus_bootstrap.js';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.min.css';
import './styles/app.css';
import './styles/table.css';
import './styles/detalhes.css';
import './styles/mensagens.css';

document.addEventListener('shown.bs.offcanvas', (event) => {
    if (event.target.id !== 'detalhesProcesso') {
        return;
    }
    document.getElementById('detalhesProcessoLabel')?.focus();
});