"use strict";

import { GAME_MODES } from "./constants.js";

export class DifficultyManager {
  constructor() {
    this.currentDifficulty = GAME_MODES.EASY;
  }

  setDifficulty(modeId) {
    const mode = GAME_MODES[modeId.toUpperCase()];
    if (mode) {
      this.currentDifficulty = mode;
      return true;
    }
    return false;
  }

  getConfig() {
    return this.currentDifficulty;
  }
}
