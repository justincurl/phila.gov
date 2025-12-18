<?php
/**
 * Emergency Alert Component
 * 
 * A full-width alert component with a red background that appears on every page.
 * Used for critical city-wide emergency notifications.
 *
 * @package phila-gov
 */
?>
<div id="emergency-alert" role="alert" aria-live="assertive">
  <div class="emergency-alert-container">
    <span class="emergency-alert-icon" aria-hidden="true">
      <i class="fas fa-exclamation-triangle"></i>
    </span>
    <p class="emergency-alert-message">
      I-95 is closed because of a bridge collapse caused by a fuel tanker truck catching fire.
    </p>
  </div>
</div>
