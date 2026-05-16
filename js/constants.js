"use strict";

export const GAME_CONFIG = {
  FLIP_BACK_DELAY: 1000,
  SCORE_PER_MATCH: 100,
  TIME_BONUS_MULTIPLIER: 10,
  COMBO_MULTIPLIERS: {
    1: 1,
    2: 1.5,
    3: 2,
    4: 3
  }
};

export const GAME_MODES = {
  EASY: {
    id: 'easy',
    name: 'Easy',
    grid: { rows: 4, cols: 4 },
    totalCards: 16,
    timer: 60
  },
  MEDIUM: {
    id: 'medium',
    name: 'Medium',
    grid: { rows: 5, cols: 4 },
    totalCards: 20,
    timer: 90
  },
  HARD: {
    id: 'hard',
    name: 'Hard',
    grid: { rows: 6, cols: 6 },
    totalCards: 36,
    timer: 120
  }
};

export const CARD_DATA = [
  { id: 1, name: "Terasering Panyaweuyan" },
  { id: 2, name: "Gunung Ciremai" },
  { id: 3, name: "Curug Muara Jaya" },
  { id: 4, name: "Situ Cipanten" },
  { id: 5, name: "Paralayang Majalengka" },
  { id: 6, name: "Bukit Mercury" },
  { id: 7, name: "Talaga Herang" },
  { id: 8, name: "Kebun Teh Cipasung" },
  { id: 9, name: "Bendungan Rentang" },
  { id: 10, name: "Curug Cipeuteuy" },
  { id: 11, name: "Goa Lalay" },
  { id: 12, name: "Jembar Waterpark" },
  { id: 13, name: "Kebun Pinus Argalingga" },
  { id: 14, name: "Taman Dirgantara" },
  { id: 15, name: "Alun-alun Majalengka" },
  { id: 16, name: "BIJB Kertajati" },
  { id: 17, name: "Situ Sangiang" },
  { id: 18, name: "Curug Sawer" }
];

export const STORAGE_KEYS = {
  HIGH_SCORE: "majalengka_memory_match_highscore"
};

export const RATING_THRESHOLDS = {
  MASTER: { accuracy: 90, stars: 3, label: "Master Explorer" },
  TRAVELLER: { accuracy: 70, stars: 2, label: "Great Traveler" },
  ADVENTURER: { accuracy: 0, stars: 1, label: "Adventurer" }
};
