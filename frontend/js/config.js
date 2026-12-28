const Constants = {
  API_BASE_URL: window.location.origin + window.location.pathname.replace(/frontend\/.*$/, 'backend/'),
  TOKEN_KEY: 'emir_photo_token',
  READ_NEWS_KEY: 'emir_photo_read_news',
  ROLES: { ADMIN: 'admin', PHOTOGRAPHER: 'photographer', CLIENT: 'client' },
  STAFF: ['admin', 'photographer']
};

if (window.top !== window.self) {
  window.top.location.replace(window.self.location.href);
}
