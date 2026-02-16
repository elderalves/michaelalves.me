<?php

function get_portfolio_tags($arrSkill, $taxonomyTerms) {
  
  $tagsArr = [];

  foreach($arrSkill as $singleSkill) {
    if(strpos($taxonomyTerms['tag'], $singleSkill)) {
      array_push($tagsArr, $singleSkill);
    } 
  }

  return $tagsArr;
}