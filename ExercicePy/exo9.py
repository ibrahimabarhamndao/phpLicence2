totalCahiers = 73
tailleGroupe = 8

NbreDeGroupe = totalCahiers / tailleGroupe
cahiersRestants = totalCahiers % tailleGroupe

print(f"Groupes complets : {NbreDeGroupe}")
print(f"Cahiers restants : {cahiersRestants}")