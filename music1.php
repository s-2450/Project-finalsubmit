<?php
$pageTitle = "Group 3 Project";
// Include the header file
include 'header.php';

// Load XML and Retrieve Song Data
$xmlFile = './XML/itemDetail.xml'; 

$detail = null;
$targetId = 1; // This page (music1.php) is hardcoded to display ID 1

if (file_exists($xmlFile)) {
    // Suppress PHP errors internally to handle XML parsing failure gracefully
    libxml_use_internal_errors(true); 
    $xml = simplexml_load_file($xmlFile);
    
    if ($xml === false) {
        // XML failed to load or parse
        libxml_clear_errors();
    } else {
        // XML loaded successfully, perform XPath query to find the specific detail block
        $result = $xml->xpath("//Detail[id={$targetId}]"); 
        if (!empty($result)) {
            $detail = $result[0];
        }
    }
}

// Handle Case: Song Not Found or XML Error
if (!$detail) {
    echo '<main class="container my-5">';
    echo '<div class="row"><div class="col-md-1"></div>';
    echo '<div class="col-md-10"><div class="alert alert-danger">Song details not found. Please check the XML path or file content.</div></div>';
    echo '<div class="col-md-1"></div></div>';
    echo '</main>';
    include 'footer.php';
    exit; // Stop execution
}

// Extract Common Song Data
$songName = (string)$detail->SongName;
$singer = (string)$detail->Singer;
$date = (string)$detail->Date;
$videoUrl = (string)$detail->VideoURL;

?>

<main class="container my-5">
    <div class="row">
      <div class="col-md-1"></div>
      <div class="col-md-10">
        <h1 class="h2 mb-2"><?php echo htmlspecialchars($songName); ?></h1>
        <div class="meta"><?php echo htmlspecialchars($singer); ?> · <?php echo htmlspecialchars($date); ?></div>

        <!-- Play the music -->
        <section class="mb-5">
            <div class="ratio ratio-16x9">
              <iframe src="<?php echo htmlspecialchars($videoUrl); ?>" title="<?php echo htmlspecialchars($songName); ?> Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </section>

        <section class="mb-4">
          
          <h3>Song Info</h3>
          <?php if (isset($detail->SongInfo)): ?>
          <p>
            Composer: <?php echo htmlspecialchars((string)$detail->SongInfo->Composer); ?><br />
            Lyricist: <?php echo htmlspecialchars((string)$detail->SongInfo->Lyricist); ?><br />
            Arranger: <?php echo htmlspecialchars((string)$detail->SongInfo->Arranger); ?><br />
            Producer: <?php echo htmlspecialchars((string)$detail->SongInfo->Producer); ?>
          </p>
          <?php endif; ?>
          
          <h3 class="mt-4">Lyrics</h3>

          <?php 
          // Lyrics
          if (isset($detail->Lyrics)) {
              $currentParagraph = ''; // Accumulator for lines in the current paragraph
              
              // Iterate through all child nodes under <Lyrics> (either <Line> or <ParagraphSeparator>)
              foreach ($detail->Lyrics->children() as $child) {
                  $nodeName = $child->getName();
                  
                  if ($nodeName === 'Line') {
                      // Accumulate line, adding an HTML line break (<br />) after each line
                      $currentParagraph .= htmlspecialchars(trim((string)$child)) . '<br />';
                      
                  } elseif ($nodeName === 'ParagraphSeparator') {
                      // Encountered a separator, output the accumulated paragraph content
                      if (!empty($currentParagraph)) {
                          // Output a paragraph <p> with default bottom margin (large spacing)
                          // rtrim() removes the final <br /> tag
                          echo '<p>' . rtrim($currentParagraph, '<br />') . '</p>'; 
                          $currentParagraph = ''; // Clear for the next paragraph
                      }
                  }
              }
              
              // Output the last unsaved paragraph (if it exists)
              if (!empty($currentParagraph)) {
                  echo '<p>' . rtrim($currentParagraph, '<br />') . '</p>';
              }
          }
          ?>
          
        </section>
        
        <p><a href="musicitems1.php">&larr; Back to list</a></p>
      </div>
      <div class="col-md-1"></div>
    </div>
</main>
<?php
// Include the footer file
include 'footer.php';
?>