import React from 'react';
import ReactDOM from 'react-dom/client';

function Example() {
    return (
<div class="table-wrapper">
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Department</th>
          <th>Hire Date</th>
          <th>Salary ($)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>101</td>
          <td>Alice Johnson</td>
          <td>HR</td>
          <td>2018-03-15</td>
          <td>52,000</td>
        </tr>
        <tr>
          <td>102</td>
          <td>Bob Smith</td>
          <td>Finance</td>
          <td>2017-06-01</td>
          <td>65,000</td>
        </tr>
        <tr>
          <td>103</td>
          <td>Clara Davis</td>
          <td>IT</td>
          <td>2019-11-20</td>
          <td>72,500</td>
        </tr>
        <tr>
          <td>104</td>
          <td>Daniel Lee</td>
          <td>Marketing</td>
          <td>2020-01-10</td>
          <td>58,000</td>
        </tr>
        <tr>
          <td>105</td>
          <td>Ella Brown</td>
          <td>Sales</td>
          <td>2016-08-23</td>
          <td>60,500</td>
        </tr>
        <tr>
          <td>106</td>
          <td>Frank Wilson</td>
          <td>Finance</td>
          <td>2018-05-12</td>
          <td>68,200</td>
        </tr>
        <tr>
          <td>107</td>
          <td>Grace Miller</td>
          <td>IT</td>
          <td>2015-09-18</td>
          <td>75,000</td>
        </tr>
        <tr>
          <td>108</td>
          <td>Henry Clark</td>
          <td>HR</td>
          <td>2021-02-03</td>
          <td>50,000</td>
        </tr>
        <tr>
          <td>109</td>
          <td>Ivy Lopez</td>
          <td>Sales</td>
          <td>2019-07-14</td>
          <td>62,000</td>
        </tr>
        <tr>
          <td>110</td>
          <td>Jack Martinez</td>
          <td>Marketing</td>
          <td>2017-12-29</td>
          <td>59,500</td>
        </tr>
        <tr>
          <td>111</td>
          <td>Karen Evans</td>
          <td>Finance</td>
          <td>2014-04-08</td>
          <td>70,000</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
    );
}

export default Example;

if (document.getElementById('example')) {
    const Index = ReactDOM.createRoot(document.getElementById("example"));

    Index.render(
        <React.StrictMode>
            <Example/>
        </React.StrictMode>
    )
}
