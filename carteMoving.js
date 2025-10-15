const card = document.querySelectorAll(".card");

card.forEach((el) => {
  el.addEventListener("mousemove", (e) => {
    let elRect = el.getBoundingClientRect();
    let x = e.clientX - elRect.x;
    let y = e.clientY - elRect.y;

    let midCardWidth = elRect.width / 2;
    let midCardHeight = elRect.height / 2;

    let angleY = -(x - midCardWidth) / 2.58;
    let angleX = (y - midCardHeight) / 2.58;
    console.log(e.clientX);
    let p = 1.1;
    let glowX = (x / elRect.width) * 100;
    let glowY = (y / elRect.height) * 100;

    el.children[0].style.transform = `rotateX(${angleX}deg) rotateY(${angleY}deg) scale(${p})`;
  });

  el.addEventListener("mouseleave", () => {
    el.children[0].style.transform = `rotateX(0) rotateY(0) scale(1)`;
  });
});
