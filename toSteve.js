const button = document.querySelector(".add");
const task = document.querySelector(".tasks");
const input = document.querySelector("input");

button.addEventListener("click", () => {
  if (input.value === "") return;
  let p = input.value;

  task.innerHTML += `<div class="task">
        <span class="spin">${p}</span> 
        <button class="del"> Del </button>
        </div>
      `;
  const spin = document.querySelectorAll(".spin");

  const del = document.querySelectorAll(".del");
  del.forEach((deli, index) => {
    deli.addEventListener("click", (e) => {
      console.log(e);

      e.currentTarget.parentNode.remove();
    });
  });

  spin.forEach((spino) => {
    spino.addEventListener("click", (e) => {
      e.currentTarget.classList.toggle("selected");
    });
  });
  input.value = "";
});
