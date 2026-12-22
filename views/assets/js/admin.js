setText('memberCount', app.members.filter(member => member.status === 'Pending').length);
setText('reportCount', app.reports.filter(report => report.status === 'Pending review').length);
setText('issueCount', app.issues.filter(issue => issue.status !== 'Resolved').length);

const publishedEvents = app.events.filter(event => event.status === 'Published').length;
const activeServices = app.services.filter(service => service.status === 'Active').length;
setText('contentSummary', publishedEvents + ' upcoming events · ' + activeServices + ' active service listings');
