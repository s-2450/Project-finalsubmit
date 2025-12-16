<?php
$pageTitle = "Group 3 Project";
$currentPage = 3; // Current page number is fixed to 3 for this file
$itemsPerPage = 5; // Defines how many items per page

// Calculate the starting index for the XML nodes (XML nodes are zero-indexed)
$startIndex = ($currentPage - 1) * $itemsPerPage; 
$songCount = 0; // Counter used to track the current song index during the loop

// Include the header file
include 'header.php';
?>

<main class="container my-5">
    <h2 class="mb-4">All Songs</h2>

    <div class="articles-list">
        <?php
        // XML Loading and Parsing
        $xmlFile = 'XML/item.xml';
        if (file_exists($xmlFile)) {
            // Attempt to load the XML file
            $xml = simplexml_load_file($xmlFile);
            if ($xml !== false) {
              // XML loaded successfully

              // Iterate and Apply Server-Side Pagination Logic
              foreach ($xml->Song as $song) {
                  
                  // Only display songs within the current page's range
                  if ($songCount >= $startIndex && $songCount < $startIndex + $itemsPerPage) {
                      
                      // Safely convert SimpleXMLElement to string and escape HTML special characters for display
                      $songName = htmlspecialchars((string)$song->SongName);
                      $singer = htmlspecialchars((string)$song->Singer);
                      $date = htmlspecialchars((string)$song->Date);
                      $photo = htmlspecialchars((string)$song->photo);
                      $pageLink = htmlspecialchars((string)$song->PageLink);

                      // Output the song item structure (using Bootstrap classes for layout)
                      echo <<<HTML
                          <article class="article-item row align-items-start">
                              <div class="col-12 col-md-3 mb-3 mb-md-0">
                                  <a href="{$pageLink}" title="{$songName}">
                                      <img src="{$photo}" alt="{$songName}" class="article-thumb img-fluid" />
                                  </a>
                              </div>
                              <div class="col-12 col-md-9">
                                  <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between">
                                      <div>
                                          <div class="article-meta">{$date}</div>
                                          <h4 class="mt-2 mb-1">
                                                <a class="article-title" href="{$pageLink}">{$songName}</a>
                                            </h4>
                                        </div>
                                        <div class="mt-2 mt-sm-0 ms-sm-3 text-muted">Singer: {$singer}</div>
                                    </div>
                                </div>
                            </article>
                            <br />
                            <hr class="footer-divider" />
                            <br />
                        HTML;
                    }
                    $songCount++; // Increment the counter regardless of whether the song was displayed
                }
            } else {
                // XML parsing failed
                echo '<p class="text-danger">Error: Failed to parse item.xml.</p>';
            }
        } else {
            // XML file not found
            echo '<p class="text-danger">Error: item.xml file not found at XML/item.xml.</p>';
        }
        ?>
    </div>

    <!-- Pagination controls -->
    <nav class="mt-4" aria-label="Page navigation">
      <div class="d-flex justify-content-center">
        <ul class="pagination">
          <li class="page-item">
            <a class="page-link" href="musicitems2.php">Prev</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="musicitems1.php">1</a>
          </li>
          <li class="page-item">
            <a class="page-link" href="musicitems2.php">2</a>
          </li>
          <li class="page-item active">
            <a class="page-link" href="musicitems3.php">3</a>
          </li>
          <li class="page-item"> 
            <a class="page-link" href="coming-soon.php">Next</a>
          </li>
        </ul>
      </div>
    </nav>
</main>

<?php
// Include the footer file
include 'footer.php';
?>