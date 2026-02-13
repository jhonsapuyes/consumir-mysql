

function make_forms(pt1) {
    let form_use=""
    form_use += '<div id="box_'+pt1[0]+'_'+pt1[1]+'">'
    form_use += '<div id="titleForm_'+pt1[1]+'"> <text>'+pt1[2]+' '+pt1[1]+'</text></div>'
    form_use += '<div id="boxForm_'+pt1[0]+'_'+pt1[1]+'">'
    form_use += '<form id="form_'+pt1[0]+'_'+pt1[1]+'">'
        for (let i = 0; i < pt1[3]; i++) {
            form_use += '<input type="text" id="data_'+pt1[0]+'_'+pt1[1]+'_'+(i+1)+'"'
            if(pt1[0] == "put" && i == 0){
                form_use += 'style="display:block;"'
            }
            form_use += 'class="dataSend_'+pt1[1]+'">'
        }

        form_use +='<input type="button" id="btnForm_'+pt1[0]+'_'+pt1[1]+'" class="btnForm_'+pt1[1]+'" value="'+pt1[2]+'">'
    form_use +='</form></div></div>'
    return form_use;
}

export function call_form(pt1){
    let parametros_forms= pt1.split("_")

    let use_form=""
    if (parametros_forms[1] == "ingresar" || parametros_forms[1] == "search") {
        use_form += make_forms(["get",parametros_forms[0],parametros_forms[1],2])
    }
    else if (parametros_forms[1] == "suscribir" || parametros_forms[1] == "send") {
        use_form += make_forms(["post",parametros_forms[0],parametros_forms[1],4])
    } 
    else if (parametros_forms[1] == "actualizar" || parametros_forms[1] == "update") {
        use_form += make_forms(["put",parametros_forms[0],parametros_forms[1],3])
    }
    else if (parametros_forms[1] == "borrar" || parametros_forms[1] == "delete") {
        use_form += make_forms(["delete",parametros_forms[0],parametros_forms[1],2])
    }
    else {
        console.log("error-callForm");
    }
    document.getElementById("resp_2").innerHTML= use_form
}

