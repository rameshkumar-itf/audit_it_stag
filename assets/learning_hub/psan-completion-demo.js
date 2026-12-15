// Example host-page integration. A production host can send event.detail to
// its authenticated endpoint and recover a pending submission with
// window.PIRBLearning.getCompletion() after the course script loads.
window.addEventListener('pirb:course-completed', ({ detail }) => {
  if (detail.courseId !== 'pirb-psan') return;

  window.setTimeout(() => {
    window.alert('Demo host page received the PSAN course completion event.');
  }, 0);
});
