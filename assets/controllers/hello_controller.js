import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['name', 'output'];

    connect() {
        this.outputTarget.textContent = 'Stimulus está ativo nesta página.';
    }

    greet(event) {
        event.preventDefault();

        const name = this.nameTarget.value.trim();
        this.outputTarget.textContent = name === ''
            ? 'Digite um nome para continuar.'
            : `Olá, ${name}.`;
    }
}
