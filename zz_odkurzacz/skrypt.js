let meimeilocation = 0
let meimei = document.createElement("img")
meimei.src = "meimei.gif"
document.getElementById(meimeilocation).appendChild(meimei)
move_options()


function move(id) {
    if (meimeilocation == id+1 || meimeilocation == id+4 ||meimeilocation == id-4) {
        document.getElementById(id).appendChild(meimei)
        meimeilocation = id
        move_options(id)
    }
}

function move_options() {
    if (meimeilocation > 0 && !(meimeilocation % 4 == 0)) {
        document.getElementById(meimeilocation-1).style.backgroundColor = "teal"
    }
    if (meimeilocation > 0) {
        document.getElementById(meimeilocation-4).style.backgroundColor = "teal"
    }
    document.getElementById(meimeilocation+1).style.backgroundColor = "teal"
    document.getElementById(meimeilocation+4).style.backgroundColor = "teal"
}