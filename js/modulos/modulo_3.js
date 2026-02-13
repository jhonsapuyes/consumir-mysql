

export function make_peticion(pt1) {
	let data_use= pt1[0].split("_")

	let data_inputs= document.querySelectorAll(".dataSend_"+data_use[2])
	let data_in=[]
	for (const inputs of data_inputs) {
		if(inputs.id.slice(0,-2) == "data_"+data_use[1]+"_"+data_use[2]){
			data_in.push(inputs.value);
		}
	}

	let formData= new FormData();
    formData.append('execute', data_use[1]); 
	formData.append('type', data_use[2]); 
	formData.append('data_use', data_in); 

    fetch("php/handler/index.php", { method:'POST',body:formData})
	.then( res => res.json())
	.then(data => {
		if(data == 'error'){
			console.log("ERROR")
		}
		else{
    	       console.log(data)
		}
	})
}

