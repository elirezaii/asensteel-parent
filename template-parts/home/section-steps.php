<?php
$title = get_sub_field("title");
$steps = get_sub_field("step_by_step");
?>

<?php if (isset($steps) && !empty($steps)) {
    $i = 1;
    $startColor = "#233664";
    $endColor = "#29cc8d";
    $numColors = count($steps);
    $colors = generateColors($startColor, $endColor, $numColors);
?>
    <section class="section-base section-steps">
        <?php if (isset($title) && !empty($title)) { ?>
            <div class="flex items-center justify-between mb-12 tab:mb-6">
                <span class="flex items-center gap-3 text-[14px] text-[#233564] font-bold">
                    <i class="icon-cart1 text-[#233564] text-[17px]"></i>
                    <?= @esc_attr($title) ?>
                </span>
            </div>
        <?php } ?>
        <ul class="grid grid-flow-col gap-x-20 gap-y-10 list-section-steps overflow-hidden a-xl:grid-cols-4 a-xl:grid-flow-dense ml:gap-x-8 a-md:gap-x-3 a-md:grid-cols-4">
            <?php foreach ($steps as $key => $value) {
            ?>
                <li class="flex flex-col items-center justify-start gap-6 bg-white max-w-xs z-10">
                    <span class='step-counter text-[41px] text-[#ffffff] font-bold w-[50px] h-[50px] bg-[#233664] rounded-xl flex items-center justify-center' style="background: <?= @$colors[$i - 1] ?>;">
                        <?php if ($numColors == $i) { ?>
                            <i class="icon-tik text-[13px] text-[#ffffff]"></i>
                        <?php } else {  ?>
                            <ins class="mt-1"><?= @$i ?></ins>
                        <?php } ?>
                    </span>
                    <span class='text-[16px] text-[#233564] font-bold text-center line-clamp-2 a-md:text-[14px]'>
                        <?= @esc_attr($value['step']) ?>
                    </span>
                </li>
            <?php $i++;
            } ?>
        </ul>
    </section>
<?php } ?>