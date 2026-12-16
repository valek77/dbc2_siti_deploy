(function() {
  if (!localStorage.getItem('cookieConsent')) {
      const style = document.createElement('style');
      style.innerHTML = `
        .cookie-banner-wrapper {
          position: fixed;
          bottom: max(12px, env(safe-area-inset-bottom));
          left: 12px;
          right: 12px;
          z-index: 99999;
          display: flex;
          justify-content: center;
          pointer-events: none;
          font-family: inherit;
          animation: slideUp 0.5s ease-out forwards;
        }
        @keyframes slideUp {
          from { transform: translateY(100%); }
          to { transform: translateY(0); }
        }
        .cookie-banner-container {
          background: #ffffff;
          box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.15);
          padding: 18px 24px;
          width: min(100%, 1120px);
          border-radius: var(--r-lg);
          display: flex;
          flex-direction: row;
          align-items: center;
          gap: 24px;
          pointer-events: auto;
          border: 1px solid var(--line);
        }
        .cookie-content {
          flex: 1;
        }
        .cookie-content p {
          font-size: 14.5px;
          line-height: 1.6;
          color: var(--muted);
          margin: 0;
        }
        .cookie-content a {
          color: var(--primary);
          text-decoration: underline;
          font-weight: 600;
        }
        .cookie-actions {
          display: flex;
          flex-direction: column;
          gap: 12px;
          min-width: 0;
        }
        .cookie-btn {
          padding: 14px 24px;
          border-radius: var(--r-pill);
          font-size: 14px;
          font-weight: 700;
          cursor: pointer;
          text-align: center;
          transition: all 0.2s ease;
          border: none;
          font-family: var(--font-display);
        }
        .cookie-btn-primary {
          background: var(--primary);
          color: #fff;
          box-shadow: 0 4px 12px rgba(35, 79, 153, 0.3);
        }
        .cookie-btn-primary:hover {
          background: var(--primary-dark);
          transform: translateY(-2px);
        }
        @media (max-width: 768px) {
          .cookie-banner-container {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 16px;
          }
          .cookie-actions {
            flex-direction: row;
          }
          .cookie-btn {
            flex: 1;
          }
        }
        @media (max-width: 480px) {
          .cookie-actions {
            flex-direction: column;
          }
        }
      `;
      document.head.appendChild(style);

      const wrapper = document.createElement('div');
      wrapper.className = 'cookie-banner-wrapper';
      wrapper.innerHTML = `
        <div class="cookie-banner-container">
          <div class="cookie-content">
            <p>Utilizziamo i cookies esclusivamente per consentire la navigazione del presente sito. Sono esclusi cookies analitici, di profilazione o di qualsiasi diversa tipologia.</p>
            <p><a href="cookie-policy.php">Cookie policy</a></p>
          </div>
          <div class="cookie-actions">
            <button class="cookie-btn cookie-btn-primary" id="btn-accept-cookie">Accetto i cookies tecnici</button>
          </div>
        </div>
      `;
      document.body.appendChild(wrapper);

      document.getElementById('btn-accept-cookie').addEventListener('click', function() {
        localStorage.setItem('cookieConsent', 'accepted');
        wrapper.remove();
      });
  }
})();
