import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ["children"]

    static values = {
        index    : Number,
        prototype: String,
        name     : String,
    }

    add(event)
    {
        const html = this.prototypeValue.replaceAll(this.nameValue, this.indexValue);
        this.childrenTarget.insertAdjacentHTML('beforeend', html);
        this.indexValue++;
    }
    remove(event)
    {
        event.target.parentElement.remove();
    }
}
