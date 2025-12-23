<?php

namespace Ashez1313\TildaIntegration\Domain\ValueObject\Crm;

enum CrmEntityType: string
{
    case LEAD = 'LEAD';
    case DEAL = 'DEAL';
}
