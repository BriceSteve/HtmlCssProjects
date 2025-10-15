const canvas = document.querySelector("canvas");

let context = canvas.getContext("2d");

// function drawScreen() {
//   context.beginPath();
//   context.strokeStyle = "#f1f1f1";
//   context.lineWidth = 5;
//   context.arc(100, 100, 40, 0, Math.PI * 2, false);
//   context.stroke();
//   context.closePath();
//   context.rotate(34)
// }

drawScreen();

function drawScreen() {
  context.fillStyle = "orange";
  context.strokeStyle = "blue";
  context.setTransform(1,0,1,1,1,0)
  context.translate(10,120)
  context.scale(3,2)
  context.lineWidth = 2;
  context.fillRect(10, 10, 40, 40);
  context.strokeRect(0, 0, 60, 60);
  context.clearRect(20, 20, 20, 20);
  
}

/*function drawScreen1() {
  context.fillStyle = "orange";
  context.strokeStyle = 'blue'
  context.lineWidth = 2
  context.fillRect(10,10,40,40)
  context.strokeRect(0,0,60,60)
  context.clearRect(20,20,20,20)
}*/
