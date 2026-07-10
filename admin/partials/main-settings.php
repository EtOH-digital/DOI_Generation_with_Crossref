<?php
// Réglages déplacés vers ScholariaPress > Métadonnées (chantier options individuelles sap_doi_*).
?>
<div class="wrap">
    <h1 class="wp-heading-inline"><?php echo esc_html( get_admin_page_title() ); ?></h1>
    <a class="page-title-action" href="<?php echo admin_url('options-general.php?page=doi-creator&tab=logs'); ?>">View Submission Logs</a>

    <div class="notice notice-info" style="padding: 1em; margin-top: 1em;">
        <p>
            <?php _e( 'Les réglages Crossref (identifiants, endpoints, préfixe DOI, mode, etc.) ont été déplacés vers' ); ?>
            <a href="<?php echo esc_url( admin_url( 'options-general.php?page=scholaria-press&tab=metadata' ) ); ?>"><?php _e( 'Réglages > ScholariaPress > Métadonnées' ); ?></a>.
        </p>
    </div>
</div>
