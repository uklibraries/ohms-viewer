<?php
$fileserver = (isset($config['fileserver']) ? $config['fileserver'] : '');

$filepath = $interview->media_url;
if (strpos($filepath, 'http://') !== false || strpos($filepath, 'https://') !== false):
    $linkToMedia = $filepath;
else:
    $linkToMedia = 'http://' . $fileserver . $interview->file_name;
endif;

$validClipFormats = array('audio', 'audiotrans', 'video');
$clipFormat = $interview->clip_format;
if (strtolower($interview->clipsource) == "aviary"):
    $mediaFormat = $clipFormat == 'video' ? 'mp4' : 'mp3';
else:
    $mediaFormat = substr($linkToMedia, -3, 3);
endif;

if ($mediaFormat == 'mpga'):
    $mediaFormat = "mp3";
endif;

if ($clipFormat == 'audio'):
    ?>
    <div class="audio-player">
        <audio id="my_player" controls
               preload="auto"  class="audio video-js">
            <source src="<?php echo $linkToMedia ?>" type="audio/<?php echo $mediaFormat ?>" />

        </audio>
    </div>
    <?php
else:
    
    ?>  

    <div class="video-player">
        <video id="my_player" controls
               preload="auto"  class="video-js">
            <source src="<?php echo $linkToMedia ?>" type="video/<?php echo $mediaFormat ?>" />
            <?php
            // Read into a local first: $interview->captions is a magic
            // property (__get) and the interview classes have no __isset(),
            // so empty()/isset()/?? on it directly are always "not set" and
            // no <track> was ever printed (AVIARY-6533).
            $captions = $interview->captions;
            ?>
            <?php if (is_array($captions) && count($captions) > 0): ?>
                <?php foreach ($captions as $cap): ?>
                    <?php if (!empty($cap['src'])): ?>
                        <track
                            kind="captions"
                            src="<?= htmlspecialchars($cap['src'], ENT_QUOTES) ?>"
                            <?= !empty($cap['srclang']) ? 'srclang="' . htmlspecialchars($cap['srclang'], ENT_QUOTES) . '"' : '' ?>
                            <?= !empty($cap['label']) ? 'label="' . htmlspecialchars($cap['label'], ENT_QUOTES) . '"' : '' ?>
                            >
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
        </video>
    </div>
<?php endif;
