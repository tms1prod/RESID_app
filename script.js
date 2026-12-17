const tabs = document.querySelectorAll('[role="tab"]');
    const panels = document.querySelectorAll('[role="tabpanel"]');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Désélectionner tout
        tabs.forEach(t => t.setAttribute('aria-selected', 'false'));
        panels.forEach(p => (p.hidden = true));

        // Activer l'onglet cliqué
        tab.setAttribute('aria-selected', 'true');
        document.getElementById(tab.getAttribute('aria-controls')).hidden = false;
      });
    });

    // Exemple : mettre à jour ou masquer le badge
    function setNotificationCount(n) {
      const badge = document.getElementById('badge');
      badge.textContent = n;
      badge.hidden = n <= 0;
    }
    // setNotificationCount(0); // masque le badge