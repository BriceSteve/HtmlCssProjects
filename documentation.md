Fonctionnement de l'application :
dans nos routes on specifie les controllers a utiliser selon l'url que l'on recoit.
- pour la gestion des erreurs lors de la soumission de formulaire on  declare un tableau d'erreur et on y met les differentes erreurs rencontrer lors de la soumission de notre formulaire et on le renvoie avec la vue create.view.php(la page de creation sur laquelle on se trouve) si le tableau est non vide, sinon on insere simplement nos donne dans la base de donnee et on redirige ver index.view.php

Point Important
Il faut utiliser les fonction d'echappement des caractere lors de la creation de nouvelle donnee dans la base de donne