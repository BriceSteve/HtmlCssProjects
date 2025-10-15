const obj = {
    a: 125,
    b: 100,
    c: 56,
    d: 458,
    e: 47,
    f: 100,
  };
  
  const objJSONString = JSON.stringify(obj, (prop, val) => {
    if (val > 100) {
      return undefined;
    }
    return val;
  },5);
  
  console.log(objJSONString);
  
  const JSONToJS = JSON.parse(objJSONString, (prop, val) => {
    if (val < 100) {
      console.log(`${prop} est inferieur a 100`);
    }
    return val;
  });
  console.log(JSONToJS);
  