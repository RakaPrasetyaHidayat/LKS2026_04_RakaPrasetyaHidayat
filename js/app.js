"use strict";


const GAME_CONFIG = {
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

const GAME_MODES = {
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

const CARD_DATA = null; // Unused, we construct dynamically

const STORAGE_KEYS = {
  HIGH_SCORE: "majalengka_memory_match_highscore"
};

const RATING_THRESHOLDS = {
  MASTER: { accuracy: 90, stars: 3, label: "Master Explorer" },
  TRAVELLER: { accuracy: 70, stars: 2, label: "Great Traveler" },
  ADVENTURER: { accuracy: 0, stars: 1, label: "Adventurer" }
};

const utils = {
  debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  },

  qs(selector, parent = document) {
    return parent.querySelector(selector);
  },

  qsa(selector, parent = document) {
    return parent.querySelectorAll(selector);
  }
};

function shuffle(array) {
  const shuffled = [...array];
  let currentIndex = shuffled.length;
  let randomIndex;

  while (currentIndex !== 0) {
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;

    [shuffled[currentIndex], shuffled[randomIndex]] = [
      shuffled[randomIndex],
      shuffled[currentIndex],
    ];
  }

  return shuffled;
}

class Timer {
  constructor(duration, onTick, onComplete) {
    this.duration = duration;
    this.onTick = onTick;
    this.onComplete = onComplete;
    this.timeLeft = duration;
    this.timerId = null;
  }

  start() {
    if (this.timerId) return;
    
    this.timerId = setInterval(() => {
      this.timeLeft--;
      this.onTick(this.timeLeft);

      if (this.timeLeft <= 0) {
        this.stop();
        this.onComplete();
      }
    }, 1000);
  }

  stop() {
    if (this.timerId) {
      clearInterval(this.timerId);
      this.timerId = null;
    }
  }

  reset() {
    this.stop();
    this.timeLeft = this.duration;
    this.onTick(this.timeLeft);
  }

  getTimeLeft() {
    return this.timeLeft;
  }
}



const storage = {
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



class DifficultyManager {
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



class ComboManager {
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
    if (this.combo === 1) return "Nice!";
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

class StatsManager {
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



class ScoreManager {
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




class UIController {
  constructor() {
    this.elements = {
      board: utils.qs("#game-board"),
      timer: utils.qs("#timer"),
      score: utils.qs("#score"),
      matchedPairs: utils.qs("#matched-pairs"),
      highScore: utils.qs("#high-score"),
      landingSection: utils.qs("#landing-section"),
      gameSection: utils.qs("#game-section"),
      resultModal: utils.qs("#result-modal"),
      resultTitle: utils.qs("#result-title"),
      resultMessage: utils.qs("#result-message"),
      startBtn: utils.qs("#start-game-btn"),
      restartBtn: utils.qs("#restart-game-btn"),
      backMenuBtn: utils.qs("#btn-back-menu"),
      
      statsPanel: utils.qs("#stats-panel"),
      statAccuracy: utils.qs("#stat-accuracy"),
      statMoves: utils.qs("#stat-moves"),
      statMisses: utils.qs("#stat-misses"),
      comboContainer: utils.qs("#combo-container"),
      difficultyBtns: utils.qsa(".btn-difficulty"),
      ratingContainer: utils.qs("#performance-rating"),
      finalAccuracy: utils.qs("#final-accuracy"),
      finalMoves: utils.qs("#final-moves"),
      finalCombo: utils.qs("#final-combo")
    };
  }

  showLanding() {
    this.elements.landingSection.style.display = "block";
    this.elements.gameSection.style.display = "none";
    this.elements.resultModal.classList.remove("active");
  }

  showGame() {
    this.elements.landingSection.style.display = "none";
    this.elements.gameSection.style.display = "block";
    this.elements.resultModal.classList.remove("active");
  }

  setGridClass(rows, cols) {
    this.elements.board.classList.remove("grid-4x4", "grid-5x4", "grid-6x6");
    this.elements.board.classList.add(`grid-${rows}x${cols}`);
  }

  renderBoard(cards, onCardClick) {
    this.elements.board.innerHTML = "";
    
    cards.forEach((card, index) => {
      const cardElement = this.createCardElement(card, index, onCardClick);
      this.elements.board.appendChild(cardElement);
    });
  }

  createCardElement(card, index, onClick) {
    const cardDiv = document.createElement("div");
    cardDiv.className = "card";
    cardDiv.dataset.index = index;
    cardDiv.id = `card-${index}`;

    const inner = document.createElement("div");
    inner.className = "card-inner";

    const front = document.createElement("div");
    front.className = "card-front";

    const back = document.createElement("div");
    back.className = "card-back";
    back.style.backgroundImage = `url('${card.img}')`;
    back.style.backgroundSize = "cover";
    back.style.backgroundPosition = "center";

    const overlay = document.createElement("div");
    overlay.className = "card-overlay";
    overlay.textContent = card.name;
    back.appendChild(overlay);

    inner.appendChild(front);
    inner.appendChild(back);
    cardDiv.appendChild(inner);

    cardDiv.addEventListener("click", () => onClick(index));
    
    return cardDiv;
  }

  updateStats(stats) {
    const { 
      time, score, matchedPairs, totalPairs, highScore, 
      accuracy, moves, misses 
    } = stats;
    
    if (time !== undefined) this.elements.timer.textContent = time;
    if (score !== undefined) this.elements.score.textContent = score;
    if (matchedPairs !== undefined && totalPairs !== undefined) {
      this.elements.matchedPairs.textContent = `${matchedPairs}/${totalPairs}`;
    }
    if (highScore !== undefined) this.elements.highScore.textContent = highScore;
    
    if (accuracy !== undefined) this.elements.statAccuracy.textContent = `${accuracy}%`;
    if (moves !== undefined) this.elements.statMoves.textContent = moves;
    if (misses !== undefined) this.elements.statMisses.textContent = misses;
  }

  showComboFeedback(text) {
    if (!text) return;
    
    this.elements.comboContainer.innerHTML = "";
    const badge = document.createElement("div");
    badge.className = "combo-badge";
    badge.textContent = text;
    this.elements.comboContainer.appendChild(badge);

    setTimeout(() => {
      badge.style.animation = "popOut 0.3s ease-in forwards";
      setTimeout(() => badge.remove(), 300);
    }, 1500);
  }

  flipCard(index) {
    const card = utils.qs(`#card-${index}`);
    if (card) card.classList.add("flipped");
  }

  unflipCard(index) {
    const card = utils.qs(`#card-${index}`);
    if (card) card.classList.remove("flipped");
  }

  markMatched(index) {
    const card = utils.qs(`#card-${index}`);
    if (card) {
      card.classList.add("matched");
      card.classList.remove("flipped");
      card.classList.add("flipped");
    }
  }

  markMismatch(index1, index2) {
    const card1 = utils.qs(`#card-${index1}`);
    const card2 = utils.qs(`#card-${index2}`);
    
    if (card1) card1.classList.add("mismatch");
    if (card2) card2.classList.add("mismatch");

    setTimeout(() => {
      if (card1) card1.classList.remove("mismatch");
      if (card2) card2.classList.remove("mismatch");
    }, 400);
  }

  showModal(modalId, data = {}) {
    if (modalId === "result") {
      const { title, message, isWin, stars, ratingLabel, stats } = data;
      this.elements.resultTitle.textContent = title;
      this.elements.resultMessage.textContent = message;
      
      this.elements.resultTitle.className = isWin ? "game-over-win" : "game-over-lose";
      
      this.renderRating(stars, ratingLabel);
      
      this.elements.finalAccuracy.textContent = `${stats.accuracy}%`;
      this.elements.finalMoves.textContent = stats.moves;
      this.elements.finalCombo.textContent = stats.maxCombo;
      
      this.elements.resultModal.classList.add("active");
    }
  }

  renderRating(starCount, label) {
    this.elements.ratingContainer.innerHTML = "";
    
    const starsDiv = document.createElement("div");
    starsDiv.className = "stars";
    starsDiv.innerHTML = "★".repeat(starCount) + "☆".repeat(3 - starCount);
    
    const labelDiv = document.createElement("div");
    labelDiv.className = "rating-label";
    labelDiv.textContent = label;
    
    this.elements.ratingContainer.appendChild(starsDiv);
    this.elements.ratingContainer.appendChild(labelDiv);
  }

  hideModals() {
    this.elements.resultModal.classList.remove("active");
  }

  bindDifficultySelection(handler) {
    this.elements.difficultyBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        this.elements.difficultyBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        handler(btn.dataset.difficulty);
      });
    });
  }

  bindStartGame(handler) {
    this.elements.startBtn.addEventListener("click", handler);
  }

  bindRestartGame(handler) {
    this.elements.restartBtn.addEventListener("click", handler);
  }

  bindBackMenu(handler) {
    if(this.elements.backMenuBtn) {
      this.elements.backMenuBtn.addEventListener("click", handler);
    }
  }
}











class Game {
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
    this.ui.bindRestartGame(() => {
      this.resetState();
      this.ui.showLanding();
    });
    
    this.ui.bindBackMenu(() => {
      this.resetState();
      this.ui.showLanding();
    });
  }

  start() {
    this.ui.showGame();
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
    const pairs = [];
    
    // We only have 4 local assets, so we duplicate them to fulfill any required grid sizes
    const baseCards = [
      { id: 1, name: "Situ Cipanten", img: "assets/situ-cipanten.jpg" },
      { id: 2, name: "Alun-alun Majalengka", img: "assets/bunderan-munjul.jpg" },
      { id: 3, name: "Terasering", img: "assets/panyaweuyan.jpg" },
      { id: 4, name: "BIJB Kertajati", img: "assets/bandara-kertajati.jpg" }
    ];

    for (let i = 0; i < pairCount; i++) {
        const cardToUse = baseCards[i % baseCards.length];
        pairs.push({...cardToUse});
        pairs.push({...cardToUse});
    }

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
      this.isLocked = true;
      setTimeout(() => {
        this.checkMatch();
      }, 400);
    }
  }

  checkMatch() {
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




document.addEventListener("DOMContentLoaded", () => {
  const ui = new UIController();
  const game = new Game(ui);

  game.init();
});
