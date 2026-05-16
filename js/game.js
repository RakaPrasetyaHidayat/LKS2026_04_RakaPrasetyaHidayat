"use strict";

import { GAME_CONFIG, CARD_DATA } from "./constants.js";
import { shuffle } from "./shuffle.js";
import { Timer } from "./timer.js";
import { storage } from "./storage.js";

import { DifficultyManager } from "./difficultyManager.js";
import { ComboManager } from "./comboManager.js";
import { StatsManager } from "./statsManager.js";
import { ScoreManager } from "./scoreManager.js";

export class Game {
  constructor(ui) {
    this.ui = ui;
    this.cards = [];
    this.flippedCards = [];
    this.matchedPairs = 0;
    this.score = 0;
    this.isLocked = false;
    this.isPlaying = false;
    
    this.difficulty = new DifficultyManager();
    this.combo = new ComboManager();
    this.stats = new StatsManager();
    this.scoreSystem = new ScoreManager();
    
    this.timer = null;
  }

  init() {
    const highScore = storage.getHighScore();
    this.ui.updateStats({ highScore });
    
    this.ui.bindDifficultySelection((mode) => {
      this.difficulty.setDifficulty(mode);
    });
    
    this.ui.bindStartGame(() => this.start());
    this.ui.bindRestartGame(() => this.start());
  }

  start() {
    this.ui.hideModals();
    this.resetState();
    
    const config = this.difficulty.getConfig();
    this.prepareCards(config.totalCards);
    
    this.timer = new Timer(
      config.timer,
      (time) => this.handleTick(time),
      () => this.handleGameOver(false)
    );

    this.ui.setGridClass(config.grid.rows, config.grid.cols);
    this.ui.renderBoard(this.cards, (index) => this.handleCardClick(index));
    
    this.ui.updateStats({
      time: config.timer,
      score: 0,
      matchedPairs: 0,
      totalPairs: config.totalCards / 2,
      accuracy: 0,
      moves: 0,
      misses: 0
    });
    
    this.isPlaying = true;
    this.timer.start();
  }

  resetState() {
    if (this.timer) this.timer.stop();
    this.cards = [];
    this.flippedCards = [];
    this.matchedPairs = 0;
    this.score = 0;
    this.isLocked = false;
    this.isPlaying = false;
    
    this.combo.reset();
    this.stats.reset();
  }

  prepareCards(count) {
    const pairCount = count / 2;
    const selectedData = CARD_DATA.slice(0, pairCount);
    const pairs = [...selectedData, ...selectedData];
    this.cards = shuffle(pairs);
  }

  handleCardClick(index) {
    if (this.isLocked || !this.isPlaying) return;
    
    const cardElement = document.getElementById(`card-${index}`);
    if (cardElement.classList.contains("flipped") || cardElement.classList.contains("matched")) {
      return;
    }

    this.ui.flipCard(index);
    this.flippedCards.push(index);

    if (this.flippedCards.length === 2) {
      this.checkMatch();
    }
  }

  checkMatch() {
    this.isLocked = true;
    const [index1, index2] = this.flippedCards;
    const card1 = this.cards[index1];
    const card2 = this.cards[index2];

    const isMatch = card1.id === card2.id;
    this.stats.recordAttempt(isMatch);

    if (isMatch) {
      this.handleMatch(index1, index2);
    } else {
      this.handleMismatch(index1, index2);
    }

    const currentStats = this.stats.getStats();
    this.ui.updateStats({
      accuracy: currentStats.accuracy,
      moves: currentStats.moves,
      misses: currentStats.misses
    });
  }

  handleMatch(index1, index2) {
    this.matchedPairs++;
    
    this.combo.increment();
    const multiplier = this.combo.getMultiplier();
    this.score += this.scoreSystem.calculateMatchScore(multiplier);
    
    this.ui.markMatched(index1);
    this.ui.markMatched(index2);
    this.ui.showComboFeedback(this.combo.getFeedbackText());
    
    this.ui.updateStats({
      score: this.score,
      matchedPairs: this.matchedPairs,
      totalPairs: this.difficulty.getConfig().totalCards / 2
    });

    this.flippedCards = [];
    this.isLocked = false;

    if (this.matchedPairs === this.difficulty.getConfig().totalCards / 2) {
      this.handleGameOver(true);
    }
  }

  handleMismatch(index1, index2) {
    this.combo.reset();
    this.ui.markMismatch(index1, index2);
    
    setTimeout(() => {
      this.ui.unflipCard(index1);
      this.ui.unflipCard(index2);
      this.flippedCards = [];
      this.isLocked = false;
    }, GAME_CONFIG.FLIP_BACK_DELAY);
  }

  handleTick(time) {
    this.ui.updateStats({ time });
  }

  handleGameOver(isWin) {
    this.isPlaying = false;
    if (this.timer) this.timer.stop();

    if (isWin) {
      const timeLeft = this.timer.getTimeLeft();
      const bonus = this.scoreSystem.calculateTimeBonus(timeLeft);
      this.score += bonus;
      this.ui.updateStats({ score: this.score });
    }

    const isNewHigh = storage.saveHighScore(this.score);
    this.ui.updateStats({ highScore: storage.getHighScore() });

    const finalStats = this.stats.getStats();
    const comboStats = this.combo.getStats();
    const rating = this.scoreSystem.getRating(finalStats.accuracy);

    const title = isWin ? "Selamat! Anda Menang!" : "Waktu Habis!";
    const message = isWin 
      ? `Luar biasa! Skor Akhir: ${this.score}${isNewHigh ? ' (Skor Terbaik Baru!)' : ''}`
      : `Jangan menyerah! Skor Akhir: ${this.score}`;

    this.ui.showModal("result", {
      title,
      message,
      isWin,
      stars: rating.stars,
      ratingLabel: rating.label,
      stats: {
        accuracy: finalStats.accuracy,
        moves: finalStats.moves,
        maxCombo: comboStats.maxCombo
      }
    });
  }
}
