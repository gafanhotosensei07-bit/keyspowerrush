function gen(){
return 'PRS-'+Math.random().toString(36).substring(2,6).toUpperCase()+'-'+Math.random().toString(36).substring(2,6).toUpperCase()
}

async function createKey(){

let email=document.getElementById("email").value
let key=gen()

await fetch("../api/create_key.php",{
method:"POST",
headers:{'Content-Type':'application/json'},
body:JSON.stringify({email,key})
})

load()

}

async function toggle(id){

await fetch("../api/toggle.php",{
method:"POST",
headers:{'Content-Type':'application/json'},
body:JSON.stringify({id})
})

load()

}

async function load(){

let res=await fetch("../api/list_keys.php")
let data=await res.json()

let html=""

data.forEach(k=>{

html+=`<tr>
<td>${k.email}</td>
<td>${k.license_key}</td>
<td>${k.status}</td>
<td><button onclick="toggle(${k.id})">Alterar</button></td>
</tr>`

})

document.getElementById("list").innerHTML=html

}

load()