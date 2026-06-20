// import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;

document.addEventListener("alpine:init", () => {
    Alpine.data("pomodoroTimer", () => ({
        // Default waktu dalam menit
        durations: {
            pomodoro: 25,
            shortBreak: 5,
            longBreak: 15,
        },
        mode: "pomodoro",
        timeLeft: 25 * 60, // Konversi ke detik
        isRunning: false,
        timerInterval: null,

        get formattedTime() {
            let minutes = Math.floor(this.timeLeft / 60);
            let seconds = this.timeLeft % 60;
            return `${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
        },

        switchMode(newMode) {
            this.pauseTimer();
            this.mode = newMode;
            this.timeLeft = this.durations[newMode] * 60;
        },

        toggleTimer() {
            if (this.isRunning) {
                this.pauseTimer();
            } else {
                this.startTimer();
            }
        },

        startTimer() {
            this.isRunning = true;
            this.timerInterval = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    this.pauseTimer();
                    // Opsional: tambahkan suara saat timer selesai
                    alert("Waktu habis!");
                }
            }, 1000);
        },

        pauseTimer() {
            this.isRunning = false;
            clearInterval(this.timerInterval);
        },
    }));
});

Alpine.start();
