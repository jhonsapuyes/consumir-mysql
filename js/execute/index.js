

import {init_web} from '../../js/modulos/modulo_1.js';
import {call_form} from '../../js/modulos/modulo_2.js';
import {make_peticion} from '../../js/modulos/modulo_3.js';

init_web()

window.addEventListener('click', (e) => {
    //console.log(e.target)
    switch (e.target.className) {
        case "btns_users":
            call_form(e.target.id)
            break;
        case "btns_data":
            call_form(e.target.id)
            break;
        case "btnForm_users":
            make_peticion([e.target.id])
            break;
        case "btnForm_data":
            make_peticion([e.target.id])
            break;
        default:
            console.log(5555)
    }
})

