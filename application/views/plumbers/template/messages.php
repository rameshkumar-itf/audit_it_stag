<?php if (!empty($messages)){ ?>

    <?php foreach ($messages as $msg){ ?>

        <?php
            $subject_data = !empty($msg['subject_data']) ? unserialize($msg['subject_data']) : [];
            $body_data    = !empty($msg['body_data']) ? unserialize($msg['body_data']) : [];

            $msg_subject = str_replace('{cocno}', '{Number}', $msg['subject']);
            $msg_body    = $msg['msg_body'];

            $subject = !empty($subject_data)
                ? str_replace(array_keys($subject_data), array_values($subject_data), $msg_subject)
                : $msg_subject;

            $body = !empty($body_data)
                ? str_replace(array_keys($body_data), array_values($body_data), $msg_body)
                : $msg_body;

            $bodylines = explode("\n", $body);
            $firstLine = trim(preg_replace("/\r|\n/", '', $bodylines[0]));

            $datetime1 = new DateTime($msg['created_at']);
            $datetime2 = new DateTime();
            $interval  = $datetime1->diff($datetime2);

            if ($interval->d > 0) {
                $msgTime = $interval->d . ' days ago';
            } elseif ($interval->h > 12) {
                $msgTime = $interval->h . ':' . $interval->i . ' ago';
            } else {
                $msgTime = date('h:i a', strtotime($msg['created_at']));
            }
        ?>

        <div class="message-body mt-3">

            <?php if ($msg['view_status'] == '0') : ?>
                <span class="notify"></span>
            <?php endif; ?>

            <div class="header d-flex justify-content-between">

                <p class="message-title <?= ($msg['status'] == '1') ? 'completed' : '' ?>"
                   data-item="<?= $msg['id'] ?>">
                   <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 0C24.8366 0 32 7.16344 32 16C32 24.8366 24.8366 32 16 32C7.16344 32 0 24.8366 0 16C0 7.16344 7.16344 0 16 0Z" fill="#00ADED" fill-opacity="0.1"/>
                    <path d="M16 0C24.8366 0 32 7.16344 32 16C32 24.8366 24.8366 32 16 32C7.16344 32 0 24.8366 0 16C0 7.16344 7.16344 0 16 0Z" stroke="#E5E7EB"/>
                    <path d="M9.5 8C8.67188 8 8 8.67188 8 9.5C8 9.97187 8.22188 10.4156 8.6 10.7L15.4 15.8C15.7562 16.0656 16.2438 16.0656 16.6 15.8L23.4 10.7C23.7781 10.4156 24 9.97187 24 9.5C24 8.67188 23.3281 8 22.5 8H9.5ZM8 11.5V18C8 19.1031 8.89688 20 10 20H22C23.1031 20 24 19.1031 24 18V11.5L17.2 16.6C16.4875 17.1344 15.5125 17.1344 14.8 16.6L8 11.5Z" fill="#00ADED"/>
                    </svg> 
                   <?= $subject; ?>
                </p>

                <span class="read_msg" data-item="<?= $msg['id'] ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 13 19" fill="none">
                        <path d="M2 2L11 9.5L2 17"
                              stroke="<?= ($msg['status'] == '1') ? '#00ADED' : '#10B2EE' ?>"
                              stroke-width="3"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </span>

            </div>

            <p class="message-content">
                <?= htmlspecialchars(strip_tags($firstLine), ENT_QUOTES, 'UTF-8'); ?>
            </p>

            <div class="footer d-flex justify-content-between">
                <p>by PIRB</p>
                <p><?= $msgTime; ?></p>
            </div>

        </div>

    <?php } ?>

<?php }else{ ?>

    <span>No messages found.</span>

<?php } ?>