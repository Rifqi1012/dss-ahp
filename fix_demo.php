<?php

$file = 'database/seeders/DemoSeeder.php';
$content = file_get_contents($file);

$search = "            \$c1 = KpiCriteria::create(['kpi_template_id' => \$kpi->id, 'name' => 'Kebiasaan Kerja', 'ahp_weight' => 0.25]);
            \$c2 = KpiCriteria::create(['kpi_template_id' => \$kpi->id, 'name' => 'Efisiensi', 'ahp_weight' => 0.75]);
            
            KpiSubcriteria::create(['kpi_criteria_id' => \$c1->id, 'name' => 'Disiplin Waktu', 'target_score' => 5, 'ahp_weight' => 0.6]);
            KpiSubcriteria::create(['kpi_criteria_id' => \$c1->id, 'name' => 'Kerjasama Tim', 'target_score' => 5, 'ahp_weight' => 0.4]);
            
            KpiSubcriteria::create(['kpi_criteria_id' => \$c2->id, 'name' => 'Pencapaian Target', 'target_score' => 5, 'ahp_weight' => 0.8]);
            KpiSubcriteria::create(['kpi_criteria_id' => \$c2->id, 'name' => 'Kualitas Kerja', 'target_score' => 5, 'ahp_weight' => 0.2]);";

$replace = "            \$c1 = KpiCriteria::create(['kpi_template_id' => \$kpi->id, 'name' => 'Kebiasaan Kerja']);
            \$c2 = KpiCriteria::create(['kpi_template_id' => \$kpi->id, 'name' => 'Efisiensi']);
            
            KpiSubcriteria::create(['kpi_criteria_id' => \$c1->id, 'name' => 'Disiplin Waktu', 'ahp_weight' => 0.15]);
            KpiSubcriteria::create(['kpi_criteria_id' => \$c1->id, 'name' => 'Kerjasama Tim', 'ahp_weight' => 0.10]);
            
            KpiSubcriteria::create(['kpi_criteria_id' => \$c2->id, 'name' => 'Pencapaian Target', 'ahp_weight' => 0.60]);
            KpiSubcriteria::create(['kpi_criteria_id' => \$c2->id, 'name' => 'Kualitas Kerja', 'ahp_weight' => 0.15]);";

$content = str_replace($search, $replace, $content);

$search2 = "\$weighted = \$baseScore * \$sub->ahp_weight * \$crit->ahp_weight;";
$replace2 = "\$weighted = \$baseScore * \$sub->ahp_weight;";

$content = str_replace($search2, $replace2, $content);

file_put_contents($file, $content);
