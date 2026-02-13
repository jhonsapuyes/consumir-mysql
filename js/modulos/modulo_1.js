

function make_buttons(pt1) {
    let btn_use="";
    btn_use += '<div id="box_'+pt1[1]+'_'+pt1[0]+'"><div id="boxButton_'+pt1[1]+'_'+pt1[0]+'">'
    btn_use += '<input type="button" id="'+pt1[1]+'_'+pt1[0]+'" class="btns_'+pt1[1]+'" value="'+pt1[0]+'">'
    btn_use += '</div></div>'
    return btn_use;
}

export function init_web() {

    //hacer header y componentes embebidos
    //hacer section y componentes embebidos
    //hacer footer y componentes embebidos


    let use_web= "";
    use_web += make_buttons(["suscribir","users"]);
    use_web += make_buttons(["ingresar","users"]);
    use_web += make_buttons(["actualizar","users"]);
    use_web += make_buttons(["borrar","users"]);

    use_web += make_buttons(["search","data"]);
    use_web += make_buttons(["send","data"]);
    use_web += make_buttons(["update","data"]);
    use_web += make_buttons(["delete","data"]);
    
    document.getElementById("resp_1").innerHTML= use_web
}

export function web_modify() {
    //hacer header y componentes embebidos
    //hacer section y componentes embebidos
    //hacer footer y componentes embebidos
}

