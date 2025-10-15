let addToDoButton = document.getElementById("addToDo");
let toDoContainer = document.getElementById("toDoContainer");
let inputField = document.getElementById("inputField");

addToDoButton.onclick = () => {
    //verifier si L'input n'est pas vide
    if(inputField.value != ""){
        var paragraph = document.createElement("p")
    }
    //valoriser ce paragraphe avec le contenue de l'input
    paragraph.innerText = inputField.value;
    //stylise le paragraphe
    paragraph.classList.add("paragraph_style")

    //inserer le paragraphe dans l'element toDoContainer
    toDoContainer.appendChild(paragraph)

    //vider l'input quand le paragraphe est ajoute
    inputField.value =""

    //Barrer le paragraphe lorsqu'on clique dessus
    paragraph.addEventListener("click", () => {
        paragraph.classList.add("paragraph_click")
    })

    //supprimer la tache quand on double click sur la tache
    paragraph.addEventListener("dblclick", () => {
        toDoContainer.removeChild(paragraph)
    })
}