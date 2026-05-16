"use strict";

import { STORAGE_KEYS } from "./constants.js";

export const storage = {
  getHighScore() {
    try {
      const score = localStorage.getItem(STORAGE_KEYS.HIGH_SCORE);
      return score ? parseInt(score, 10) : 0;
    } catch (e) {
      return 0;
    }
  },

  saveHighScore(score) {
    try {
      const currentHigh = this.getHighScore();
      if (score > currentHigh) {
        localStorage.setItem(STORAGE_KEYS.HIGH_SCORE, score.toString());
        return true;
      }
      return false;
    } catch (e) {
      return false;
    }
  }
};
