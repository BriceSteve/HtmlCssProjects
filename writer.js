const text = document.querySelector(".sec-text");
const textLoad = () => {
  setTimeout(() => {
    text.textContent = "Freelancer";
  }, 0);
  setTimeout(() => {
    text.textContent = "Blogger";
  }, 4000);
  setTimeout(() => {
    text.textContent = "youtuber";
  }, 8000);
  setTimeout(() => {
    text.textContent = "chauffeur";
  }, 12000);
};

textLoad();
setInterval(textLoad, 16000)




/*
en fait la logique qui sevit derriere l'effet de machine a ecrire en Js est que on va definir une fonction qui va s'executer a chaque fois que la premiere animation de l'effet sera termine.
dans la fonction qui gere cette logique on assigne simplement une nouvelle valeur on conteneur de texte a chaque fois qu'une animation  c'est termine */