import {Component, OnInit} from '@angular/core';
import {PrimeIcons} from "primeng/api";

@Component({
  selector: 'app-timeline',
  templateUrl: './timeline.component.html',
  styleUrls: ['./timeline.component.css']
})
export class TimelineComponent implements OnInit {

  events: any[]

  ngOnInit() {
    this.events = [
      {
        semester: 1,
        steps: [
          "attend Cours : State of the art and article presentations",
          "submit Rapport annuel, attend Cours : Design Science for Research",
          "submit choix d'un directeur de thèse",
          "attend Cours : Writing scientific paper"
        ]
      },
      {
        semester: 2,
        steps: [
          "submit Rapport annuel"
        ],
        icon: PrimeIcons.CHECK_CIRCLE
      },
      {semester: 3, steps: []},
      {
        semester: 4, steps: [
          "submit sujet de thèse",
          "submit Rapport annuel"
        ]
      },
      {semester: 5, steps: []},
      {
        semester: 6, steps: [
          "submit Rapport annuel"
        ]
      },
      {
        semester: 7, steps: [
          "submit rapport d'avancement de la thèse"
        ]
      },
      {
        semester: 8, steps: [
          "submit composition du jury",
          "submit Rapport annuel"
        ]
      },
      {
        semester: 9, steps: [
          "submit manuscrit de thèse",
          "attend 5 jours de séminaires scientifique avancé",
          "version corrigée et amendée du manuscrit"
        ]
      },
      {
        semester: 10, steps: [
          "defend soutenance publique",
          "submit rapport final"
        ]
      }
    ];
  }
}
