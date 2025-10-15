 /*
         scrollTop et scrollY c'est en fait, la meme chose mais seulement utiliser sur 2 differents objet l'objet window et l'objet document
        */
      const containerIndic = document.querySelector(".container-indic");
      const indic = containerIndic.querySelector(".indic");
      const { scrollHeight, clientHeight, scrollTop } =
        document.documentElement;
      console.log(scrollHeight);
      //console.log(clientHeight);
      window.addEventListener("scroll", handleScroll);

      function handleScroll() {
        const { scrollHeight, clientHeight, scrollTop } =
          document.documentElement;
        console.log(scrollTop, 'et', clientHeight);
        console.log(scrollHeight - clientHeight);

        const scrollPercent = (scrollTop / (scrollHeight - clientHeight)) * 100;
        console.log(scrollPercent);
        indic.style.width = `${scrollPercent}%`;
      }