<div class="container">
    <h2>pricingRecommendation Details</h2>
     <p><strong>product_id:</strong> {{ $pricingRecommendation ->product_id }}</p>
<p><strong>current_price:</strong> {{ $pricingRecommendation ->current_price }}</p>
<p><strong>recommended_price:</strong> {{ $pricingRecommendation ->recommended_price }}</p>
<p><strong>confidence_score:</strong> {{ $pricingRecommendation ->confidence_score }}</p>
<p><strong>expected_sales_lift:</strong> {{ $pricingRecommendation ->expected_sales_lift }}</p>
<p><strong>expected_margin_impact:</strong> {{ $pricingRecommendation ->expected_margin_impact }}</p>
<p><strong>recommendation_reason:</strong> {{ $pricingRecommendation ->recommendation_reason }}</p>
<p><strong>supporting_data:</strong> {{ $pricingRecommendation ->supporting_data }}</p>
<p><strong>algorithm_version:</strong> {{ $pricingRecommendation ->algorithm_version }}</p>
<p><strong>applied_at:</strong> {{ $pricingRecommendation ->applied_at }}</p>
<p><strong>retailer_feedback:</strong> {{ $pricingRecommendation ->retailer_feedback }}</p>
<p><strong>actual_performance:</strong> {{ $pricingRecommendation ->actual_performance }}</p>

</div>