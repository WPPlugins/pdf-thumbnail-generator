<?php

defined('WP_UNINSTALL_PLUGIN') || exit;

// thumbnails and settings stay here, because they are used also by the PRO version
delete_metadata( 'user', 0, 'pdf_thumbnail_pro_dismissed', '', true );
