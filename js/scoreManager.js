"use strict";

import { GAME_CONFIG, RATING_THRESHOLDS } from "./constants.js";

export class ScoreManager {
  calculateMatchScore(comboMultiplier) {
    return Math.round(GAME_CONFIG.SCORE_PER_MATCH * comboMultiplier);
  }

  calculateTimeBonus(timeLeft) {
    return timeLeft * GAME_CONFIG.TIME_BONUS_MULTIPLIER;
  }

  getRating(accuracy) {
    if (accuracy >= RATING_THRESHOLDS.MASTER.accuracy) {
      return RATING_THRESHOLDS.MASTER;
    } else if (accuracy >= RATING_THRESHOLDS.TRAVELLER.accuracy) {
      return RATING_THRESHOLDS.TRAVELLER;
    } else {
      return RATING_THRESHOLDS.ADVENTURER;
    }
  }
}
