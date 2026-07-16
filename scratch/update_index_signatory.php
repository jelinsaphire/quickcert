<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Add Signatory dropdown to letter modal
$notesHtml = '<div class="form-field">
        <label>Extra Notes</label>
        <textarea id="letterNotes" rows="2" placeholder="Optional notes..."></textarea>
      </div>';
$newHtml = $notesHtml . '
      <div class="form-field">
        <label>Authorized Signatory</label>
        <select id="letterSignatory">
          <option value="ragupathi">Ragupathi - Chief Executive Officer (CEO)</option>
          <option value="gideon">Gideon James Samuel - Director</option>
        </select>
      </div>';
$content = str_replace($notesHtml, $newHtml, $content);

// 2. Update openLetterModal
$openLetterStr = "$('letterNotes').value = data?.extra_notes||'';";
$newOpenLetterStr = "$('letterNotes').value = data?.extra_notes||'';\n  $('letterSignatory').value = data?.signatory||'ragupathi';";
$content = str_replace($openLetterStr, $newOpenLetterStr, $content);

// 3. Update saveLetter
$saveLetterStr = "const notes = $('letterNotes').value.trim();";
$newSaveLetterStr = "const notes = $('letterNotes').value.trim();\n  const signatory = $('letterSignatory').value;";
$content = str_replace($saveLetterStr, $newSaveLetterStr, $content);

$saveLetterBodyStr = "extra_notes: notes";
$newSaveLetterBodyStr = "extra_notes: notes,\n    signatory: signatory";
$content = str_replace($saveLetterBodyStr, $newSaveLetterBodyStr, $content);

// 4. Update printLetter for internship
$internshipSigOld = <<<'HTML'
          <div style="margin-top:40px;font-size:16px;line-height:1.5;">
            <strong>Best regards,</strong><br><br><br><br>
            <strong>Ragupathi</strong><br>
            <strong>Chief Executive Officer (CEO)</strong><br>
            Roriri Software Solutions
          </div>
HTML;

$internshipSigNew = <<<'JS'
          <div style="margin-top:40px;font-size:16px;line-height:1.5;">
            <strong>Best regards,</strong><br><br><br><br>
            <strong>${(data.signatory === 'gideon') ? 'Gideon James Samuel' : 'Ragupathi'}</strong><br>
            <strong>${(data.signatory === 'gideon') ? 'Director,' : 'Chief Executive Officer (CEO)'}</strong><br>
            ${(data.signatory === 'gideon') ? 'Roriri Software Solutions.' : 'Roriri Software Solutions'}
          </div>
JS;

$content = str_replace($internshipSigOld, $internshipSigNew, $content);

file_put_contents($file, $content);
echo "index.php updated with signatory selection.\n";
?>
