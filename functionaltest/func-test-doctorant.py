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

# Installation de geckodriver pour Firefox et ouverture de la session
geckodriver_autoinstaller.install() 
driver = webdriver.Firefox()
driver.get("https://unige.the-creator.ch/")
driver.maximize_window()

# Le doctorant remplit le champ username
username = driver.find_element(By.ID, value="username")
username.clear()
username.send_keys("ashley-caselli")
time.sleep(2)

# Le doctorant remplit le champ password
password = driver.find_element(By.ID, value="password")
password.clear()
password.send_keys("ncC38nvCvRsWLZ&S")
time.sleep(2)

# Cliquer sur le bouton Connexion
rechercher = driver.find_element(By.ID, value="loginbtn")
rechercher.click()
time.sleep(3)

# On vérifie que le nom de l'utilisateur est sur la page
assert "Ashley" in driver.page_source

#On vérifie qu'on a bien qu'un programme doctoral
programme = driver.find_elements(By.CLASS_NAME, value="multiline")
assert len(programme) == 1

# On clique sur le Programme doctoral
programme[0].click()
time.sleep(3)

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

for i in range(0, 7):
    etape = driver.find_element("xpath", "//li[@id='section-" + str(i) + "']//h3")
    assert etapes_et_taches[i][0] in etape.get_attribute("innerHTML")
    tache = driver.find_elements("xpath", "//li[@id='section-" + str(i) + "']//span[contains(@class, 'instancename')]")
    tache_type = driver.find_elements("xpath", "//li[@id='section-" + str(i) + "']//span[contains(@class, 'accesshide')]")
    for j in range(len(tache)):
        tache_type_balise = "<span class=\"accesshide \">" + tache_type[j].get_attribute("innerHTML") + "</span>"
        tache_info = tache[j].get_attribute("innerHTML").replace(tache_type_balise, "").strip()
        assert tache_info == etapes_et_taches[i][j+1]

# On clique sur "Marquer comme Terminé" sur l'activité "Choix d'un Directeur de Thèse"
driver.find_element("xpath", "//li[@id='section-1']").location_once_scrolled_into_view # On scrolle jusqu'à la section Préparation de la thèse
time.sleep(2)
finished_btn = driver.find_element("xpath", "//div[contains(@class, 'activity-item')]//button[@data-activityname[contains(., 'Choix')]][@data-activityname[contains(., 'directeur de thèse')]]")
finished_btn.click()
time.sleep(2)

# On clique sur "Sujet de Thèse"
activity_btn = driver.find_elements(By.CLASS_NAME, value="aalink")
activity_btn[4].click()
time.sleep(3)
assert "Sujet de thèse" in driver.find_element("xpath", "//h2").get_attribute("innerHTML") # On vérifie qu'on arrive bien à la bonne page

# On clique sur "Consulter tous les travaux remis"
submitted_work = driver.find_elements(By.CLASS_NAME, value="btn-secondary")
submitted_work[0].click()
time.sleep(3)
# On vérifie qu'on retrouve le travail du doctorant
assert "ashley@mail.com" in driver.page_source
assert "Remis pour évaluation" in driver.page_source

# On clique sur Accueil
navbar = driver.find_element(By.CLASS_NAME, value="nav-item")
navbar.click()
time.sleep(3)

# On vérifie que ce sont les mêmes tâches qui apparaissent dans la timeline
timeline_elm = driver.find_elements("xpath", "//a/h4")
for elm in timeline_elm:
    assert any(elm.get_attribute("innerHTML").lstrip().rstrip() in task for task in etapes_et_taches)

# On clique sur "Sujet de Thèse"
task_btn = driver.find_elements(By.CLASS_NAME, value="bottom-cell")
task_btn[2].click()
driver.switch_to.window(driver.window_handles[1])
time.sleep(3)
assert "Sujet de thèse" in driver.find_element("xpath", "//h2").get_attribute("innerHTML") # On vérifie qu'on arrive bien à la bonne page

# On quitte la session
driver.quit()
