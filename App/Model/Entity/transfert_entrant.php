# 1. Vérifier que tu es sur main
git branch

# 2. Créer la branche dev et basculer dessus
git switch -c dev

# 3. Vérifier que tu es bien sur dev
git branch

# 4. Ajouter tes modifications
git add .

# 5. Faire le commit
git commit -m "mon premier commit sur dev"

# 6. Envoyer la branche dev sur GitHub
git push -u origin dev