<?php
// if($count>$Limit) {
    echo'
    <div class="d-flex mt-5">
        <div class="col">
            <div class="justify-content-start mb-0 mt-3">
                Showing <b>'.((($page - 1) * $Limit) + 1).'</b> to <b>'.$srno.'</b> of <b>'.$count.'</b> entries
            </div>
        </div>
        <div class="col">
            <nav class="pagination justify-content-end">
                <ul class="pagination__wrapper d-flex align-items-center justify-content-center">';
                    $pagination = "";
                    if($lastpage >= 1){
                        // PREVIOUS BUTTON
                        if($page > 0){
                            $pagination.= '<li class="pagination__list"><a href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$prev.$sqlstring.'" class="pagination__item--arrow  link '.($page==1 ? 'pagination__item--disabled cursor-not-allowed' : '').' "><svg xmlns="http://www.w3.org/2000/svg" width="22.51" height="20.443" viewBox="0 0 512 512"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M244 400L100 256l144-144M120 256h292"></path></svg><span class="visually-hidden">pagination arrow</span></a></li>';
                        }

                        // PAGES 
                        if($lastpage < 7 + ($adjacents * 1)){ //not enough pages to bother breaking it up
                            for($counter = 1; $counter <= $lastpage; $counter++){
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link '.($counter == $page ? 'pagination__item--current' : '').'" href="'.($counter == $page ? '' : SITE_URL.$current_page.'?'.$filters.'&page='.$counter.$sqlstring).'">'.$counter.'</a></li>';
                            }
                        }elseif($lastpage > 5 + ($adjacents * 1)){
                            //enough pages to hide some
                            //close to beginning - only hide later pages
                            if($page < 1 + ($adjacents * 1)){
                                for($counter = 1; $counter < 4 + ($adjacents * 1); $counter++){
                                    $pagination.= '<li class="pagination__list"><a class="pagination__item link '.($counter == $page ? 'pagination__item--current' : '').'" href="'.($counter == $page ? '' : SITE_URL.$current_page.'?'.$filters.'&page='.$counter.$sqlstring).'">'.$counter.'</a></li>';
                                }
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="#"> ... </a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$lpm1.$sqlstring.'">'.$lpm1.'</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$lastpage.$sqlstring.'">'.$lastpage.'</a></li>';   
                            }elseif($lastpage - ($adjacents * 1) > $page && $page > ($adjacents * 1)){
                                //in middle; hide some front and some back
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=1'.$sqlstring.'">1</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=2'.$sqlstring.'">2</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=3'.$sqlstring.'">3</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="#"> ... </a></li>';
                                for($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++){
                                    $pagination.= '<li class="pagination__list"><a class="pagination__item link '.($counter == $page ? 'pagination__item--current' : '').'" href="'.($counter == $page ? '' : SITE_URL.$current_page.'?'.$filters.'&page='.$counter.$sqlstring).'">'.$counter.'</a></li>';
                                }
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="#"> ... </a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$lpm1.$sqlstring.'">'.$lpm1.'</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$lastpage.$sqlstring.'">'.$lastpage.'</a></li>';   
                            }else{
                                //close to end; only hide early pages
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=1'.$sqlstring.'">1</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=2'.$sqlstring.'">2</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="'.SITE_URL.$current_page.'?'.$filters.'&page=3'.$sqlstring.'">3</a></li>';
                                $pagination.= '<li class="pagination__list"><a class="pagination__item link" href="#"> ... </a></li>';
                                for($counter = $lastpage - (3 + ($adjacents * 1)); $counter <= $lastpage; $counter++){
                                    $pagination.= '<li class="pagination__list"><a class="pagination__item link '.($counter == $page ? 'pagination__item--current' : '').'" href="'.($counter == $page ? '' : SITE_URL.$current_page.'?'.$filters.'&page='.$counter.$sqlstring).'">'.$counter.'</a></li>';
                                }
                            }
                        }

                        // NEXT BUTTON
                        if($page < $counter){
                            $pagination.= '<li class="pagination__list '.($page==$counter-1 ? 'pagination__item--disabled cursor-not-allowed' : '').'"><a href="'.SITE_URL.$current_page.'?'.$filters.'&page='.$next.$sqlstring.'" class="pagination__item--arrow  link "><svg xmlns="http://www.w3.org/2000/svg" width="22.51" height="20.443" viewBox="0 0 512 512"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M268 112l144 144-144 144M392 256H100"></path></svg><span class="visually-hidden">pagination arrow</span></a></li>';
                        }else{
                            $pagination.= "";
                        }
                        echo $pagination;
                    }
                    echo'
                </ul>
            </nav>
        </div>
    </div>';
// }
?>