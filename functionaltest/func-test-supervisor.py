from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support import expected_conditions as EC
import geckodriver_autoinstaller
from selenium.webdriver.support.ui import Select
from selenium.webdriver.common.keys import Keys
import time
import requests
import random
from selenium.webdriver.support.wait import WebDriverWait
import collections.abc

geckodriver_autoinstaller.install() 
driver = webdriver.Firefox()
driver.get("https://unige.the-creator.ch/")
driver.maximize_window()

# Le doctorant remplit le champ username
username = driver.find_element(By.ID, value="username")
username.clear()
username.send_keys("giovanna-dimarzo")
time.sleep(2)

# Le doctorant remplit le champ password
password = driver.find_element(By.ID, value="password")
password.clear()
password.send_keys("ncC38nvCvRsWLZ&S")
time.sleep(2)

# Cliquer sur le bouton Connexion
rechercher = driver.find_element(By.ID, value="loginbtn")
rechercher.click()
time.sleep(4)

# On vérifie que le nom de l'utilisateur est sur la page
assert "Giovanna" in driver.page_source

# On clique sur "Trie par dernier accès"
sorting = driver.find_element(By.ID, value="sortingdropdown")
sorting.click()
time.sleep(2)
dernieracces = driver.find_elements(By.CLASS_NAME, value="dropdown-item")
dernieracces[20].click()
time.sleep(3)

# On affiche par Liste
display = driver.find_element(By.ID, value="displaydropdown")
display.click()
time.sleep(2)
listdisplay = driver.find_elements(By.CLASS_NAME, value="dropdown-item")
listdisplay[22].click()
time.sleep(3)

# On vérifie que le doctorant recherché est bien dans la liste
assert "Caselli Ashley" in driver.page_source

# On clique ensuite sur ce doctorant
programmes = driver.find_elements(By.CLASS_NAME, value="aalink")
programmes[0].click()
time.sleep(5)

# On vérifie si on arrive bien sur la page du doctorant
assert "Caselli Ashley" in driver.find_element("xpath", "//h1").get_attribute("innerHTML")

# On vérifie si les différentes tâches du Programme doctoral en Systèmes d'Information de la GSEM correspondent à leurs étapes respectives
# Pour cela, on parcourt chaque section de la page et on récupère les titres de chaque élément dans ces sections
# Et on les compare avec les valeurs pré-determinés suivants:
etapes_et_taches = [
    ["Généralités", "Annonces", "Règlements, directives et plan d'études du doctorat", "Informations sur les thèses de l'UNIGE"], 
    ["Préparation de la thèse", "Choix d'un directeur de thèse", "Sujet de thèse"], 
    ["Rédaction de la thèse", "Rapport d'avancement de la thèse", "Manuscrit de thèse"],
    ["Correction de la thèse", "Composition du jury", "Corrections et amendements souhaité pour le manuscrit", "Version corrigée et amendée du manuscrit"],
    ["Soutenance de la thèse", "Soutenance publique", "Rapport final"],
    ["Cours et séminaires obligatoires", "Cours : \"Design Science for Research\"", "Cours : \"State of the art and article presentations\"", "Cours : \"Writing scientific paper\"", "5 jours de séminaires scientifique avancé"],
    ["Avancement des travaux", "Rapport sur l'état d'avancement de ses travaux"]
    ]

# Pour faire cela, on doit d'abord cliquer sur l'onglet "Tout déplier"
sorting = driver.find_element(By.ID, value="collapsesections")
sorting.click()
time.sleep(2)

for i in range(0, 7):
    etape = driver.find_element("xpath", "//li[@id='section-" + str(i) + "']//h3")
    assert etapes_et_taches[i][0] in etape.get_attribute("innerHTML")
    tache = driver.find_elements("xpath", "//li[@id='section-" + str(i) + "']//span[contains(@class, 'instancename')]")
    tache_type = driver.find_elements("xpath", "//li[@id='section-" + str(i) + "']//span[contains(@class, 'accesshide')]")
    for j in range(len(tache)):
        tache_type_balise = "<span class=\"accesshide \">" + tache_type[j].get_attribute("innerHTML") + "</span>"
        tache_info = tache[j].get_attribute("innerHTML").replace(tache_type_balise, "").strip()
        assert tache_info == etapes_et_taches[i][j+1]

# On clique sur l'onglet "Tout replier"
sorting = driver.find_element(By.ID, value="collapsesections")
sorting.click()
time.sleep(2)

# On clique sur la section "Préparation de la thèse"
sorting = driver.find_element(By.ID, value="collapssesection1")
sorting.click()
time.sleep(2)
'''
# On clique sur "Marquer comme Terminé" sur l'activité "Choix d'un Directeur de Thèse"
finished_btn = driver.find_element("xpath", "//div[@data-activityname[contains(., 'Choix')]][@data-activityname[contains(., 'directeur de thèse')]]//button")
finished_btn.click()
time.sleep(2)
'''
#On clique sur "Sujet de Thèse"
activity_btn = driver.find_elements(By.CLASS_NAME, value="aalink")
activity_btn[4].click()
time.sleep(3)
assert "Sujet de thèse" in driver.find_element("xpath", "//h2").get_attribute("innerHTML") # On vérifie qu'on arrive bien à la bonne page

# On clique sur "Évaluer"
evaluate_submission = driver.find_elements(By.CLASS_NAME, value="btn-primary")
evaluate_submission[0].click()
time.sleep(3)

# On vérifie qu'on retrouve le travail du doctorant en question
assert "ashley@mail.com" in driver.page_source

# On clique sur "Non évalué"
no_evaluation = driver.find_elements("xpath", "//a[contains(@id, 'action')]")
no_evaluation[2].click()
time.sleep(3)

#On clique sur "Activer le mode édition"
edit_mode = driver.find_element("xpath", "//button[contains(@id, 'single')]")
edit_mode.click()
time.sleep(3)

# On insère la note de 0,00 dans la case correspondante (0,00 a été définie comme la note maximale)
note_string = "0,00"
note = driver.find_element(By.ID, value="grade_12_10")
note.clear()
note.send_keys(note_string)
time.sleep(2)

# On clique sur "Enregistrer"
submit = driver.find_element(By.ID, value="gradersubmit")
submit.click()
time.sleep(2)

# On clique sur "Quitter le mode édition"
edit_mode = driver.find_element("xpath", "//button[contains(@id, 'single')]")
edit_mode.click()
time.sleep(3)

# On vérifie que la note a bien été enregistrée
assert note_string in driver.page_source

# On clique sur Accueil
navbar = driver.find_element(By.CLASS_NAME, value="nav-item")
navbar.click()
time.sleep(3)

# On vérifie que le doctorant qu'on avait est bien dans la liste
assert "Caselli" in driver.page_source
assert "Ashley" in driver.page_source

# On clique sur ce doctorant
doctorant = driver.find_elements("xpath", "//img[contains(@id, 'drawer-arrow')]")
doctorant[2].click()
time.sleep(3)
doctorant[2].location_once_scrolled_into_view # On scrolle jusqu'au timeline du doctorant


# On vérifie que ce sont les mêmes tâches qui apparaissent dans la timeline
title_elm = driver.find_elements("xpath", "//a[@class='bottom-cell']//div")
for i in range(3*11-1, 4*11-1): # il y a 11 tâches par étudiants, notre étudiant est le 3ème dans la liste. On récupère donc ses tâches
    tache_raw = title_elm[i].get_attribute("innerHTML")
    # on retire les balises img contenus dans les div
    for img_balise in ["<img src=\"pix/circle-check-solid.svg\" style=\"height: 20px;\">", 
    "<img src=\"pix/circle-minus-solid.svg\" style=\"height: 20px;\">", 
    "<img src=\"pix/circle-xmark-solid.svg\" style=\"height: 20px;\">"]:
        if img_balise in tache_raw:
            tache_info = tache_raw.replace(img_balise, "").strip()
    assert any(tache_info in task for task in etapes_et_taches)

#On clique sur "Sujet de Thèse"
task_btn = driver.find_elements(By.CLASS_NAME, value="bottom-cell")
task_btn[3*11].click() # la tâche de "Sujet de Thèse" de Ashley Caselli, 3e étudiant dans la liste, est chronologiquement la 2e tâche sur les 11 de la timeline
driver.switch_to.window(driver.window_handles[1])
time.sleep(3)
assert "Sujet de thèse" in driver.find_element("xpath", "//h2").get_attribute("innerHTML") # On vérifie qu'on arrive bien à la bonne page

# On quitte la session
driver.quit()
