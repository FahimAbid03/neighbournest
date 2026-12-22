function showReports() {
  const list = byId('reportsList');
  list.replaceChildren();
  if (!app.reports.length) list.textContent = 'No reports yet.';

  for (const report of app.reports) {
    const card = copyTemplate('reportCard', {
      title: 'Reported post: ' + report.title,
      reason: 'Reason: ' + report.reason,
      status: report.status
    });
    for (const button of card.querySelectorAll('[data-decision]')) {
      const decision = button.dataset.decision;
      button.hidden = decision === 'Restored' ? report.status !== 'Hidden' : report.status !== 'Pending review';
      button.addEventListener('click', function () {
        reviewReport(report, decision);
      });
    }
    list.append(card);
  }
}

async function reviewReport(report, decision) {
  if (!await action('moderate', report.id, decision)) return;
  report.status = decision;
  showMessage('Report marked ' + decision.toLowerCase() + '.');
  showReports();
}

showReports();
