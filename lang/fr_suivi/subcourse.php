<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'subcourse', language 'fr', version '4.1'.
 *
 * @package     subcourse
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['blankwindow'] = 'Ouvrir dans une nouvelle fenêtre';
$string['blankwindow_help'] = 'Une fois sélectionné, le lien ouvrira la tâche référencé dans une nouvelle fenêtre du navigateur.';
$string['completioncourse'] = 'Exiger que la tâche soit terminé';
$string['completioncourse_help'] = 'Si ce réglage est activé, l\'activité est considérée comme terminée lorsqu\'un étudiant termine la tâche référencé.';
$string['completioncourse_text'] = 'L\'étudiant doit suivre la tâche référencé pour terminer cette activité.';
$string['currentgrade'] = 'Votre note actuelle : {$a}';
$string['currentprogress'] = 'Progrès : {$a}%';
$string['errfetch'] = 'Impossible de récupérer les notes: code d\'erreur {$a}';
$string['errlocalremotescale'] = 'Impossible de récupérer la note : la note distante utilise un barème local.';
$string['eventgradesfetched'] = 'Notes récupérés';
$string['fetchgradesmode'] = 'Récupérer les notes comme';
$string['fetchgradesmode0'] = 'Valeurs réelles';
$string['fetchgradesmode1'] = 'Valeurs en pourcentage';
$string['fetchgradesmode_help'] = 'Selon la configuration du carnet de notes dans la tâche référencé, la valeur brute et la valeur en pourcentage de la note finale du tâche peut ne pas toujours correspondre aux valeurs indiquées dans cette activité de sous-cours. Ce paramètre détermine laquelle des valeurs doit correspondre.

* Valeurs réelles - la valeur réelle de la note finale dans le référencé est récupérée comme note d\'activité dans ce sous-cours. S\'il y a des notes exclues dans la tâche référencé, la note finale en pourcentage calculée dans la tâche référencé peut ne pas correspondre au pourcentage de l\'activité du sous-cours.

* Valeurs en pourcentage - la note finale reçue dans la tâche référencé est recalculée afin que le pourcentage affiché dans la tâche référencé corresponde au pourcentage affiché dans cette activité de sous-cours. S\'il y a des notes exclues dans la tâche référencé, la valeur réelle de la note peut ne pas correspondre.';
$string['fetchnow'] = 'Récupérer maintenant';
$string['gotocoursename'] = 'Aller vers la tâche <a href="{$a->href}">{$a->name}</a>';
$string['gotorefcourse'] = 'Aller à {$a}';
$string['gotorefcoursegrader'] = 'Toutes les notes dans {$a}';
$string['gotorefcoursemygrades'] = 'Mes notes dans {$a}';
$string['gradesfetching'] = 'Récupération des notes';
$string['hiddencourse'] = '*caché*';
$string['instantredirect'] = 'Rediriger vers la tâche lié';
$string['instantredirect_help'] = 'Si activé, les utilisateurs seront redirigés vers la tâche lié quand ils essayeront d\'accéder à l\'activité subcourse. Cela n\'a pas d\'effet sur les utilisateurs qui ont la permission de récupérer les notes manuellement.';
$string['lastfetchnever'] = 'Les notes n\'ont pas encore été récupérées';
$string['lastfetchtime'] = 'Dernière synchronisation :{$a}';
$string['linkcontrol'] = 'Lien d\'activité du sous-cours';
$string['modulename'] = 'Tâche lié';
$string['modulename_help'] = 'Cette activité propose des fonctionnalités très simples mais intéressantes. Quand ajoutée dans un cours, elle se comporte comme une activité évaluée. La note pour chaque étudiant est prise dans la note final d\'un autre cours. Associé aux métacours, cela permet aux enseignants d\'organiser leur enseignement dans des tâches séparés.';
$string['modulenameplural'] = 'Tâche liés';
$string['nocoursesavailable'] = 'Aucune tâche avec des notes à récupérer';
$string['nosubcourses'] = 'Il n\'y a pas de sous-cours dans ce tâche';
$string['pluginadministration'] = 'Administration de subcourse';
$string['pluginname'] = 'Tâche lié';
$string['privacy:metadata'] = 'Subcourse n\'enregistre aucune donnée personnelle';
$string['refcourse'] = 'Tâche lié';
$string['refcourse_help'] = 'La note de l\'activité est celle du tâche lié. Les étudiants devraient être inscrits dans la tâche lié. Vous devez être un enseignant dans ce tâche pour le voir listé ici. Vous pouvez demander à un administrateur de paramétrer cette activité pour les autres cours.';
$string['refcoursecurrent'] = 'Garder le lien courant';
$string['refcourselabel'] = 'Récupérer les notes de';
$string['refcoursenull'] = 'Aucune tâche lié configuré';
$string['subcourse:addinstance'] = 'Ajouter une nouvelle activité subcourse';
$string['subcourse:begraded'] = 'Récupérer la note du tâche lié';
$string['subcourse:fetchgrades'] = 'Récupérer les notes manuellement du tâche cours lié';
$string['subcoursename'] = 'Nom de l\'activité';
$string['taskcheckcompletedrefcourses'] = 'Vérifier l\'achèvement des tâches référencés';
$string['taskfetchgrades'] = 'Récupérer les notes du tâche lié';
