"use strict";

import { utils } from "./utils.js";
import { GAME_CONFIG } from "./constants.js";

export class UIController {
  constructor() {
    this.elements = {
      board: utils.qs("#game-board"),
      timer: utils.qs("#timer"),
      score: utils.qs("#score"),
      matchedPairs: utils.qs("#matched-pairs"),
      highScore: utils.qs("#high-score"),
      startModal: utils.qs("#start-modal"),
      resultModal: utils.qs("#result-modal"),
      resultTitle: utils.qs("#result-title"),
      resultMessage: utils.qs("#result-message"),
      startBtn: utils.qs("#start-game-btn"),
      restartBtn: utils.qs("#restart-game-btn"),
      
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
    back.textContent = card.name;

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
    if (modalId === "start") {
      this.elements.startModal.classList.add("active");
    } else if (modalId === "result") {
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
    this.elements.startModal.classList.remove("active");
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
}
