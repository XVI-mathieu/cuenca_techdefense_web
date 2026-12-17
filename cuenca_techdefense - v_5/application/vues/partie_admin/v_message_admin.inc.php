<?php
/** Résultat de la dernière action d'administration : vert si elle a réussi, rouge si elle a échoué. */
?>
<?php if (VariablesGlobales::$messageAdmin !== '') : ?>
    <p class="<?php echo VariablesGlobales::$erreurAdmin ? 'message' : 'message-ok'; ?>"><?php echo htmlspecialchars(VariablesGlobales::$messageAdmin); ?></p>
<?php endif; ?>
