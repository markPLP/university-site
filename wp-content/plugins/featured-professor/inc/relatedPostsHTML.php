<?php

function relatedPostsHTML($id) {
  $postsAboutThisProf = new WP_Query(array(
    'posts_per_page' => -1,
    'post_type' => 'post',
    'meta_query' => array(
      // look in postmeta table for the key 'featuredprofessor' and the value of the current professor
      array(
        //meta_key: 'featuredprofessor', meta_value: $id
        'key' => 'featuredprofessor',
        'compare' => '=',
        'value' => $id
      )
    )
  ));

  ob_start();
  // found_posts vs the_posts
  // found_posts: the total number of posts that match the query
  // the_posts: the posts that match the query - use to loop or iterate through the posts
  if ($postsAboutThisProf->found_posts) { ?>
<p><?php the_title(); ?> is mentioned in the following posts:</p>
<ul>
  <?php
      while($postsAboutThisProf->have_posts()) {
        $postsAboutThisProf->the_post(); ?>
  <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
  <?php }
      ?>
</ul>
<?php }

  wp_reset_postdata();
  return ob_get_clean();
}