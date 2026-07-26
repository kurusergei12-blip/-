var btn = document.querySelector(".intro_right a")

let modal = document.querySelector('.modal')

let k = 0

let title = document.querySelector(".intro_right h2") 

let Colose = document.querySelector(".modal_content a")

a = ["top: 100px","bottom: 100px","left: 100px","right: 100px"]

btn.onmouseenter = function() {
    b = Math.floor(Math.random() * 4)
    btn.style = a[b]
}
title.onclick = function() {
    title.style.color = "black"
}
btn.onclick = function() {
    modal.style.display = "flex"
    setTimeout(() =>  {
    modal.style.opacity = "1"
}, 100)
}
myModalButton.onclick = function() {
    alert('Сообщение отправленно');
    k++
    if(k == 3) {
        alert('хватит!');
    }
}
Colose.onclick = function() {
    modal.style.opacity = "0"
    
    setTimeout(() =>  {
    modal.style.display = "none"
}, 2000)
}
