const learningHubContainer = document.getElementById('learning-hub');

if (learningHubContainer) {
    window.PIRBLearning.mount(learningHubContainer, {
        allowPsan: window.PIRBLearningConfig?.allowPsan ?? 0
    });
}