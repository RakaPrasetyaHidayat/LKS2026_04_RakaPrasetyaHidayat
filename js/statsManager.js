"use strict";

export class StatsManager {
  constructor() {
    this.reset();
  }

  reset() {
    this.moves = 0;
    this.attempts = 0;
    this.correctMatches = 0;
    this.failedMatches = 0;
  }

  recordAttempt(isMatch) {
    this.attempts++;
    this.moves++;
    if (isMatch) {
      this.correctMatches++;
    } else {
      this.failedMatches++;
    }
  }

  getAccuracy() {
    if (this.attempts === 0) return 0;
    return Math.round((this.correctMatches / this.attempts) * 100);
  }

  getStats() {
    return {
      moves: this.moves,
      attempts: this.attempts,
      correct: this.correctMatches,
      misses: this.failedMatches,
      accuracy: this.getAccuracy()
    };
  }
}
