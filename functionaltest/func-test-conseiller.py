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

geckodriver_autoinstaller.install() 
driver = webdriver.Firefox()
driver.get("https://unige.the-creator.ch/")
driver.maximize_window()

# Le doctorant remplit le champ username
username = driver.find_element(By.ID, value="username")
username.clear()
username.send_keys("marion-perrin")
time.sleep(2)

# Le doctorant remplit le champ password
password = driver.find_element(By.ID, value="password")
password.clear()
password.send_keys("ncC38nvCvRsWLZ&S")
time.sleep(2)

# Cliquer sur le bouton Connexion
rechercher = driver.find_element(By.ID, value="loginbtn")
rechercher.click()
time.sleep(5)

# On vérifie que le nom de l'utilisateur est sur la page
assert "Marion" in driver.page_source

# On clique sur Accueil
navbar = driver.find_element(By.CLASS_NAME, value="nav-item")
navbar.click()
time.sleep(3)

# On vérifie que le doctorant recherché est bien dans la liste
assert "De Massi" in driver.page_source
assert "Alexandre" in driver.page_source

# On change Choix de faculté de "Tous" à "GSEM"
fac_filter = driver.find_element(By.ID, value="faclist")
fac_filter.click()
time.sleep(2)
dernieracces = driver.find_elements("xpath", "//select[@id='faclist']/option")
dernieracces[1].click()
time.sleep(3)

# On vérifie que le doctorant recherché est toujours dans la liste
assert "De Massi" in driver.page_source
assert "Alexandre" in driver.page_source

# On clique sur ce doctorant
doctorant = driver.find_elements("xpath", "//img[contains(@id, 'drawer-arrow')]")
doctorant[0].click()
time.sleep(3)
doctorant[0].location_once_scrolled_into_view # On scrolle jusqu'au timeline du doctorant

# On vérifie si les différentes tâches du Programme doctoral en Systèmes d'Information de la GSEM apparaissent dans la timeline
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

title_elm = driver.find_elements("xpath", "//a[@class='bottom-cell']//div")
for i in range(0, 1*11-1): # il y a 11 tâches par étudiants, notre étudiant est le 3ème dans la liste. On récupère donc ses tâches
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
task_btn[2].click() # la tâche de "Sujet de Thèse" de Alexandre De Massi, 1er étudiant dans la liste, est chronologiquement la 3e tâche sur les 11 de la timeline
driver.switch_to.window(driver.window_handles[1])
time.sleep(3)
assert "Sujet de thèse" in driver.find_element("xpath", "//h2").get_attribute("innerHTML") # On vérifie qu'on arrive bien à la bonne page

# On clique sur "Consulter tous les travaux remis"
submitted_work = driver.find_elements(By.CLASS_NAME, value="btn-secondary")
submitted_work[0].click()
time.sleep(3)

# On vérifie que le doctorant en question n'a pas encore soumis de travaux
assert "ale@mail.com" in driver.page_source
assert "Pas de travail remis" in driver.page_source

# On quitte la session
driver.quit()