"use strict";

import { GAME_CONFIG } from "./constants.js";

export class ComboManager {
  constructor() {
    this.combo = 0;
    this.maxCombo = 0;
  }

  increment() {
    this.combo++;
    if (this.combo > this.maxCombo) {
      this.maxCombo = this.combo;
    }
    return this.combo;
  }

  reset() {
    this.combo = 0;
  }

  getMultiplier() {
    const multipliers = GAME_CONFIG.COMBO_MULTIPLIERS;
    const level = Math.min(this.combo, Object.keys(multipliers).length);
    return multipliers[level] || 1;
  }

  getFeedbackText() {
    if (this.combo >= 4) return "Amazing!";
    if (this.combo === 3) return "Great Match!";
    if (this.combo === 2) return "Combo x2!";
    return "";
  }

  getStats() {
    return {
      currentCombo: this.combo,
      maxCombo: this.maxCombo,
      multiplier: this.getMultiplier()
    };
  }
}
