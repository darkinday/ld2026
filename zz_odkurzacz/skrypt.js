let meimei = document.createElement("img")
meimei.src = "meimei.gif"

function spawn(id,whatever) {
    let spawnpoint = document.getElementById(id)
    spawnpoint.appendChild(whatever)
}

spawn(3, meimei)